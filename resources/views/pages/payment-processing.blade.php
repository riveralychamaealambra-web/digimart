@extends('layouts.main')

@section('content')

<div class="text-center py-5">

    <div class="spinner-border text-primary" style="width: 4rem; height: 4rem;"></div>

    <h3 class="mt-4 fw-bold">Processing your payment...</h3>

    <p class="text-muted">Please wait a moment while we confirm your transaction.</p>

</div>

<script>
setTimeout(function() {
    let params = new URLSearchParams(window.location.search);
    let orderId = params.get('order');

    if (!orderId) {
        window.location.href = "/shop";
        return;
    }

    window.location.href = "/checkout/success-final/" + orderId;
}, 3000);
</script>

@endsection
