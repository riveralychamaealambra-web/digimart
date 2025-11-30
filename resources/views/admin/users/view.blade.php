@extends('admin.layouts.admin')

@section('title', 'User #'.$user->id)

@section('content')

<div class="bg-white shadow-sm p-4 rounded-3 mb-4">
    <h3 class="fw-bold m-0">User #{{ $user->id }}</h3>
    <p class="text-muted m-0" style="font-size: 17px;">Full user information.</p>
</div>

<div class="bg-white shadow-sm p-4 rounded-3">

    <h5 class="fw-bold mb-3">Basic Information</h5>

    <p><strong>Name:</strong> {{ $user->name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>

    <p>
        <strong>Birthdate:</strong>
        {{ $user->birthdate ?? 'N/A' }}
    </p>

    <p>
        <strong>Registered At:</strong>
        {{ $user->created_at->format('M d, Y - h:i A') }}
    </p>

    <hr>

    <h5 class="fw-bold mb-3">Delivery Address</h5>

    <p><strong>Address Line:</strong> {{ $user->address_line ?? 'N/A' }}</p>
    <p><strong>City:</strong> {{ $user->city ?? 'N/A' }}</p>
    <p><strong>Province:</strong> {{ $user->province ?? 'N/A' }}</p>
    <p><strong>ZIP Code:</strong> {{ $user->zip ?? 'N/A' }}</p>

    <hr>

    <a href="{{ route('admin.users') }}" class="btn btn-primary mt-3">
        ← Back to Users
    </a>

</div>

@endsection
