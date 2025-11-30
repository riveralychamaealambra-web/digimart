@extends('admin.layouts.admin')

@section('title', 'Order #'.$order->id)

@section('content')

<div class="bg-white shadow-sm p-4 rounded-3 mb-4">
    <h3 class="fw-bold m-0">Order #{{ $order->id }}</h3>
    <p class="text-muted m-0" style="font-size: 17px;">Full order details.</p>
</div>

<div class="bg-white shadow-sm p-4 rounded-3">

    <p><strong>User:</strong> {{ $order->user->name }}</p>
    <p><strong>Email:</strong> {{ $order->user->email }}</p>

    <p><strong>Subtotal:</strong>
        <span class="text-success fw-bold">${{ number_format($order->subtotal, 2) }}</span>
    </p>

    <p><strong>Delivery Fee:</strong>
        <span class="text-success fw-bold">${{ number_format($order->delivery_fee, 2) }}</span>
    </p>

    <p><strong>Total:</strong>
        <span class="text-success fw-bold">
            ${{ number_format($order->total, 2) }}
        </span>
    </p>

    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

    <p><strong>Placed At:</strong>
        {{ $order->created_at->format('M d, Y - h:i A') }}
    </p>

    <hr>

    <h5 class="fw-bold mb-3">Items Purchased</h5>

    @if(is_array($order->items) && count($order->items))
        @foreach ($order->items as $item)
        <div class="border rounded p-3 mb-3">

            <h6 class="fw-bold mb-1">{{ $item['name'] }}</h6>

            <p class="m-0">
                <strong>Qty:</strong> {{ $item['qty'] }}
                <span class="ms-3 text-success">
                    <strong>Price:</strong> ${{ number_format($item['price'], 2) }}
                </span>
            </p>

            @if(isset($item['description']))
            <p class="text-muted small mt-2">{{ $item['description'] }}</p>
            @endif

        </div>
        @endforeach
    @else
        <p class="text-muted">No items found.</p>
    @endif

    {{-- Back Button --}}
    <a href="{{ route('admin.orders') }}" class="btn btn-primary mt-3">← Back to Orders</a>

</div>

@endsection
