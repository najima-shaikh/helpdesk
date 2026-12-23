<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuotationController extends Controller
{
    public function store(Request $request, ServiceRequest $serviceRequest)
    {
        abort_unless($request->user()->role === 'provider', 403);
        abort_unless(in_array($serviceRequest->status, ['open', 'quoted'], true), 409, 'This requirement is no longer accepting quotations.');
        $existingQuotation = Quotation::where('service_request_id', $serviceRequest->id)
            ->where('provider_id', $request->user()->id)
            ->first();
        abort_if($existingQuotation && $existingQuotation->status !== 'pending', 409, 'This quotation can no longer be changed.');

        $data = $request->validate([
            'quoted_price' => ['required', 'numeric', 'min:1'],
            'estimated_completion' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:3000'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);
        DB::transaction(function () use ($serviceRequest, $request, $data) {
            $lockedRequest = ServiceRequest::whereKey($serviceRequest->id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($lockedRequest->status, ['open', 'quoted'], true), 409, 'This requirement is no longer accepting quotations.');
            Quotation::updateOrCreate(
                ['service_request_id' => $lockedRequest->id, 'provider_id' => $request->user()->id],
                $data
            );
            $lockedRequest->update(['status' => 'quoted']);
        });
        return back()->with('success', 'Quotation submitted successfully.');
    }

    public function accept(Request $request, Quotation $quotation)
    {
        abort_unless($request->user()->id === $quotation->request->customer_id, 403);
        DB::transaction(function () use ($quotation, $request) {
            $serviceRequest = ServiceRequest::whereKey($quotation->service_request_id)->lockForUpdate()->firstOrFail();
            abort_unless(in_array($serviceRequest->status, ['open', 'quoted'], true), 409, 'A provider has already been assigned.');
            $lockedQuotation = Quotation::whereKey($quotation->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedQuotation->status === 'pending', 409, 'This quotation is no longer available.');
            $lockedQuotation->update(['status' => 'accepted']);
            $serviceRequest->update(['status' => 'assigned']);
            Quotation::where('service_request_id', $lockedQuotation->service_request_id)
                ->where('id', '!=', $lockedQuotation->id)
                ->update(['status' => 'rejected']);
            $booking = Booking::create([
                'booking_number' => 'BK-'.$request->user()->id.'-'.Str::upper(Str::random(8)),
                'customer_id' => $serviceRequest->customer_id,
                'provider_id' => $lockedQuotation->provider_id,
                'service_request_id' => $serviceRequest->id,
                'quotation_id' => $lockedQuotation->id,
                'status' => 'pending',
                'scheduled_at' => $serviceRequest->preferred_date,
                'amount' => $lockedQuotation->quoted_price,
            ]);
            BookingStatusHistory::create([
                'booking_id' => $booking->id,
                'from_status' => null,
                'to_status' => 'pending',
                'changed_by' => $request->user()->id,
                'note' => 'Booking created after quotation acceptance',
            ]);
        });
        return back()->with('success', 'Quotation accepted and booking created.');
    }
}
