@extends('layouts.main')

@section('title', 'Payment Successful')

@section('content')

<div class="container py-1" style="max-width: 760px;">

    {{-- SUCCESS ICON --}}
    <div class="text-center mb-4">
        <div style="
            width: 95px;
            height: 95px;
            border-radius: 50%;
            background: #28a745;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.18);
        ">
            <i class="bi bi-check-lg" style="font-size: 48px; color: white;"></i>
        </div>
    </div>

    <h2 class="fw-bold text-center mb-2" style="color:#28a745;">
        Payment Successful!
    </h2>

    <p class="text-muted text-center mb-4" style="font-size: 17px;">
        Thank you for your purchase. Your order has been successfully placed.
    </p>


    {{-- ORDER SUMMARY CARD --}}
    <div class="p-4 rounded shadow-sm mb-4 bg-white"
         style="border-left:4px solid #ff8800;">

        <h5 class="fw-bold mb-3">Order Summary</h5>

        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Order Number:</span>
            <span class="fw-semibold">#{{ $order->id }}</span>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Order Date:</span>
            <span class="fw-semibold">{{ $order->created_at->format('M d, Y • h:i A') }}</span>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Payment Method:</span>
            <span class="fw-semibold">PayPal</span>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <span class="text-muted">Status:</span>
            <span class="fw-semibold text-success">{{ $order->status }}</span>
        </div>

        <hr>

        {{-- PURCHASED ITEMS --}}
        <h6 class="fw-bold mb-3">Purchased Items</h6>

        @foreach ($order->items as $item)
            <div class="d-flex justify-content-between mb-2">
                <div>
                    <strong>{{ $item['name'] }}</strong><br>
                    <small class="text-muted">Qty: {{ $item['qty'] }}</small>
                </div>

                <span class="fw-bold" style="color:#ff8800;">
                    ${{ number_format($item['price'] * $item['qty'], 2) }}
                </span>
            </div>
        @endforeach

        <hr>

        {{-- PRICE BREAKDOWN --}}
        <div class="d-flex justify-content-between mb-2">
            <span class="text-muted">Subtotal:</span>
            <span class="fw-semibold">
                ${{ number_format($order->total - $order->delivery_fee, 2) }}
            </span>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <strong>Total:</strong>
            <strong class="text-primary fs-5">
                ${{ number_format($order->total, 2) }}
            </strong>
        </div>

    </div>


    {{-- BUTTONS --}}
    <div class="text-center mt-3">
        <a href="/orders" class="btn btn-outline-primary btn-lg px-4 shadow-sm me-2">
            View My Orders
        </a>

        <a href="/shop" class="btn btn-primary btn-lg px-4 shadow-sm">
            Continue Shopping
        </a>
    </div>

</div>

@endsection
