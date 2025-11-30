@extends('layouts.main')

@section('title', 'My Orders')

@section('content')

<div class="container py-1" style="max-width: 900px;">

    <h3 class="fw-bold mb-4">My Orders</h3>

    {{-- If no orders --}}
    @if($orders->isEmpty())
        <div class="text-center py-5">
            <h5 class="text-muted">You have no orders yet.</h5>
            <a href="/shop" class="btn btn-primary mt-3">Shop Now</a>
        </div>
    @else

    <ul class="list-group">

        @foreach ($orders as $order)
        <li class="list-group-item p-3 shadow-sm mb-3" style="border-radius: 10px;">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <strong style="font-size: 18px;">Order #{{ $order->id }}</strong><br>

                    <small class="text-muted">
                        Status:
                        <span class="fw-bold text-primary">{{ $order->status }}</span>
                    </small><br>

                    <small class="text-muted">
                        {{ $order->created_at->format('M d, Y h:i A') }}
                    </small>
                </div>

                <div class="text-end">
                    <strong class="text-success" style="font-size: 18px;">
                        ${{ number_format($order->total, 2) }}
                    </strong><br>

                    <a href="/orders/{{ $order->id }}" 
                       class="btn btn-outline-primary btn-sm mt-2">
                        View Details
                    </a>
                </div>

            </div>

        </li>
        @endforeach

    </ul>

    @endif

</div>

@endsection
