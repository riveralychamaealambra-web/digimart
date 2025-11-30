@extends('layouts.main')

@section('content')
<div class="container py-1 text-center">

    <h1 class="fw-bold text-danger mb-3">Payment Canceled</h1>

    <p class="text-muted mb-4" style="font-size:18px;">
        Your PayPal payment was canceled. No charges were made.
    </p>

    <a href="/checkout" class="btn btn-warning mt-3" style="border-radius:8px;">
        Try Again
    </a>

</div>
@endsection
