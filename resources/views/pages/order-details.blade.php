@extends('layouts.main')

@section('title', 'Order Details')

@section('content')

<div class="container py-1" style="max-width: 850px;">

    <h2 class="fw-bold mb-4">Order Details</h2>

    <div class="p-4 shadow-sm rounded" style="background: #fff;">

        {{-- ORDER HEADER --}}
        <h4 class="fw-bold mb-2">Order #{{ $order->id }}</h4>

        <p class="mb-1">
            <strong>Status:</strong>

            @if ($order->status === 'Processing')
                <span class="text-warning fw-semibold">Processing</span>
            @elseif ($order->status === 'Cancelled')
                <span class="text-danger fw-semibold">Cancelled</span>
            @else
                <span class="text-success fw-semibold">{{ $order->status }}</span>
            @endif
        </p>

        <p class="text-muted mb-4">
            <strong>Date:</strong> 
            {{ $order->created_at->format('M d, Y h:i A') }}
        </p>

        <hr>

        {{-- ITEMS LIST --}}
        <h5 class="fw-bold mb-3">Items</h5>

        @foreach ($order->items as $item)
            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <strong>{{ $item['name'] }}</strong><br>
                    <small class="text-muted">Qty: {{ $item['qty'] }}</small>
                </div>

                <div class="fw-bold">
                    ${{ number_format($item['price'] * $item['qty'], 2) }}
                </div>

            </div>
        @endforeach

        <hr>

        {{-- TOTAL --}}
        <div class="d-flex justify-content-between align-items-center mt-3">
            <h5 class="fw-bold">Total Payment:</h5>
            <h4 class="fw-bold text-success">
                ${{ number_format($order->total, 2) }}
            </h4>
        </div>

        {{-- CANCEL BUTTON (only if order is Processing) --}}
        @if ($order->status === 'Processing')
            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="mt-3">
                @csrf
                @method('PATCH')
                <button type="submit" 
                        class="btn btn-danger w-100"
                        onclick="return confirm('Are you sure you want to cancel this order?');">
                    Cancel Order
                </button>
            </form>
        @endif

    </div>

    {{-- BACK BUTTON --}}
    <div class="mt-4 text-start">
        <a href="/orders" class="btn btn-primary px-4">
            ← Back to My Orders
        </a>
    </div>

</div>

@endsection
