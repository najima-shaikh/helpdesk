<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\RequestAttachment;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RequestController extends Controller
{
    public function create()
    {
        return view('requests.create', ['categories' => Category::where('is_active', true)->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:255'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'preferred_time' => ['nullable'],
            'budget_min' => ['nullable', 'numeric', 'min:0'],
            'budget_max' => ['nullable', 'numeric', 'gte:budget_min'],
            'urgency' => ['required', 'in:normal,urgent,emergency'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $data['customer_id'] = $request->user()->id;
        $data['request_number'] = 'REQ-'.$request->user()->id.'-'.Str::upper(Str::random(8));
        unset($data['images']);
        $serviceRequest = ServiceRequest::create($data);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('requests', 'public');
                RequestAttachment::create([
                    'service_request_id' => $serviceRequest->id,
                    'path' => $path,
                    'original_name' => $image->getClientOriginalName(),
                    'mime_type' => $image->getClientMimeType(),
                    'size' => $image->getSize(),
                ]);
            }
        }
        return redirect()->route('dashboard')->with('success', 'Requirement posted successfully.');
    }

    public function index(Request $request)
    {
        $isProvider = $request->user()->role === 'provider';
        $isAdmin = $request->user()->role === 'admin';
        $canPostRequirements = $request->user()->role === 'customer';
        $query = ServiceRequest::with('category', 'quotations.provider');
        if ($isProvider) {
            $query->whereIn('status', ['open', 'quoted']);
        } elseif (! $isAdmin) {
            $query->where('customer_id', $request->user()->id);
        }
        $requests = $query->latest()->paginate(12);
        return view('requests.index', compact('requests', 'isProvider', 'isAdmin', 'canPostRequirements'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $user = auth()->user();
        $isProvider = $user->role === 'provider';
        $providerCanView = $isProvider && (
            in_array($serviceRequest->status, ['open', 'quoted'], true)
            || $serviceRequest->quotations()->where('provider_id', $user->id)->where('status', 'accepted')->exists()
        );
        abort_unless($user->role === 'admin' || $user->id === $serviceRequest->customer_id || $providerCanView, 403);
        $serviceRequest->load('category', 'attachments');
        if ($isProvider) {
            $serviceRequest->load(['quotations' => fn ($query) => $query->where('provider_id', $user->id)]);
        } else {
            $serviceRequest->load('quotations.provider.providerProfile');
        }
        return view('requests.show', compact('serviceRequest'));
    }
}
