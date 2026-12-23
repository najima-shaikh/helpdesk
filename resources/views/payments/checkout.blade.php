@extends('layouts.app')
@section('title','Secure payment')
@section('content')
<div class="auth-page"><div class="auth-card"><h1>Secure payment</h1><p class="meta">Booking {{ $booking->booking_number }}</p><h2 style="color:var(--navy)">₹{{ number_format((float)$booking->amount) }}</h2>
<button id="pay-button" class="btn btn-primary" style="width:100%">Pay securely with Razorpay</button></div></div>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('pay-button').addEventListener('click', function () {
    const options = {key:'{{ $keyId }}',amount:{{ (int)round($booking->amount*100) }},currency:'INR',name:'Help Desk',description:'{{ $booking->booking_number }}',order_id:'{{ $payment->gateway_order_id }}',handler:function(response){
        const form=document.createElement('form'); form.method='POST'; form.action='{{ route('payments.verify') }}';
        const fields={_token:'{{ csrf_token() }}',razorpay_order_id:response.razorpay_order_id,razorpay_payment_id:response.razorpay_payment_id,razorpay_signature:response.razorpay_signature};
        for(const [name,value] of Object.entries(fields)){const input=document.createElement('input');input.type='hidden';input.name=name;input.value=value;form.appendChild(input)}document.body.appendChild(form);form.submit();
    }};
    new Razorpay(options).open();
});
</script>
@endsection
