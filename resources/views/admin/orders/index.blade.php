@extends('admin.layouts.admin')

@section('title', 'Orders')

@section('content')

{{-- PAGE HEADER --}}
<div class="bg-white shadow-sm p-4 rounded-3 mb-4">
    <h3 class="fw-bold m-0">Orders</h3>
    <p class="text-muted m-0" style="font-size: 17px;">Manage all customer orders.</p>
</div>

{{-- ORDER TABLE --}}
<div class="bg-white shadow-sm p-4 rounded-3">

    <table class="table align-middle table-hover">
        <thead>
            <tr style="background:#f8f9fa;">
                <th>ID</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Placed At</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($orders as $order)
            <tr class="border-bottom">

                {{-- ORDER ID --}}
                <td class="fw-bold">{{ $order->id }}</td>

                {{-- USER --}}
                <td>{{ optional($order->user)->name ?? 'Unknown User' }}</td>

                {{-- TOTAL --}}
                <td class="text-success fw-bold">
                    ${{ number_format($order->total, 2) }}
                </td>

                {{-- STATUS --}}
                <td>
                    <span class="badge bg-secondary px-3 py-2">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>

                {{-- DATE --}}
                <td>
                    {{ \Carbon\Carbon::parse($order->created_at)->format('M d, Y - h:i A') }}
                </td>

                {{-- VIEW BUTTON (NO MODAL) --}}
                <td class="text-center">
                    <a href="{{ route('admin.orders.view', $order->id) }}"
                       class="btn btn-primary btn-sm px-3">
                        View
                    </a>
                </td>

            </tr>
            @endforeach

        </tbody>

    </table>
</div>

@endsection
