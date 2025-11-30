@extends('layouts.main')

@section('title', 'My Profile')

@section('content')

<style>
    body {
        background: #f7f7f7;
    }
.profile-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 15px 20px; /* reduced from 40px to 15px */
}

    .profile-header {
        text-align: center;
        margin-bottom: 35px;
    }
    .profile-header img {
        width: 95px;
        height: 95px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #ff8800;
    }
    .profile-header h2 {
        margin-top: 15px;
        font-weight: 700;
    }
    .tab-menu {
        display: flex;
        justify-content: center;
        gap: 25px;
        margin-bottom: 25px;
    }
    .tab-menu button {
        background: none;
        border: none;
        font-weight: 600;
        font-size: 16px;
        padding-bottom: 6px;
        cursor: pointer;
        color: #555;
        border-bottom: 2px solid transparent;
    }
    .tab-menu button.active {
        color: #ff8800;
        border-bottom: 2px solid #ff8800;
    }

    .card-section {
        background: #fff;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0px 4px 16px rgba(0,0,0,0.06);
        display: none;
    }
    .card-section.active {
        display: block;
    }
    .card-section h4 {
        font-weight: 700;
        margin-bottom: 20px;
    }

    .btn-main {
        background: #ff8800;
        color: #fff;
        border: none;
        padding: 10px 24px;
        border-radius: 6px;
        font-weight: 600;
    }
    .btn-main:hover {
        background: #ff7700;
    }

    .btn-outline {
        border: 1px solid #ff8800;
        background: none;
        color: #ff8800;
        padding: 9px 22px;
        border-radius: 6px;
        font-weight: 600;
    }
    .btn-outline:hover {
        background: #ff88003b;
    }
</style>

<div class="profile-wrapper">

    {{-- HEADER --}}
    <div class="profile-header">
        <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="user">
        <h2>{{ $user->name }}</h2>
        <p class="text-muted">{{ $user->email }}</p>
    </div>

    {{-- TABS --}}
    <div class="tab-menu">
        <button class="tab-btn active" data-target="info">Profile Info</button>
        <button class="tab-btn" data-target="password">Password</button>
        <button class="tab-btn" data-target="orders">Recent Orders</button>
        <button class="tab-btn" data-target="delete">Delete Account</button>
    </div>


    {{-- PERSONAL INFO --}}
    <div id="info" class="card-section active">
        <h4>Personal Information</h4>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" name="name" class="form-control"
                    value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Mobile Number</label>
                <input type="text" name="phone" class="form-control"
                    value="{{ $user->phone }}" placeholder="09XXXXXXXXX">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Birthdate</label>
                <input type="date" name="birthdate" class="form-control"
                    value="{{ $user->birthdate }}">
            </div>

<hr class="my-4">

<h4 class="mb-3 fw-bold">Delivery Address</h4>

<div class="row">
    <div class="col-md-12 mb-3">
        <label class="form-label fw-semibold">Address Line</label>
        <input type="text" name="address_line" class="form-control"
               value="{{ old('address_line', $user->address_line) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">City</label>
        <input type="text" name="city" class="form-control"
               value="{{ old('city', $user->city) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">Province</label>
        <input type="text" name="province" class="form-control"
               value="{{ old('province', $user->province) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label fw-semibold">ZIP Code</label>
        <input type="text" name="zip" class="form-control"
               value="{{ old('zip', $user->zip) }}">
    </div>
</div>



            <button class="btn-main">Save Changes</button>
        </form>
    </div>


    {{-- PASSWORD TAB --}}
    <div id="password" class="card-section">
        <h4>Change Password</h4>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Current Password</label>
                <input type="password" name="current_password"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">New Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm New Password</label>
                <input type="password" name="password_confirmation"
                    class="form-control" required>
            </div>

            <button class="btn btn-warning px-4">Update Password</button>
        </form>
    </div>


    {{-- RECENT ORDERS --}}
    <div id="orders" class="card-section">
        <h4>Recent Orders</h4>

        @if ($orders->isEmpty())
            <p class="text-muted">No orders yet.</p>
        @else
            @foreach ($orders as $order)
                <div class="border rounded p-3 mb-3">
                    <strong>Order #{{ $order->id }}</strong><br>
                    <small>Status: <span class="text-warning">{{ $order->status }}</span></small><br>
                    <small>{{ $order->created_at->format('M d, Y') }}</small>

                    <div class="text-end">
                        <a href="/orders/{{ $order->id }}" class="btn-outline btn-sm mt-2">View Details</a>
                    </div>
                </div>
            @endforeach

            <div class="text-end">
                <a href="/orders" class="btn btn-primary btn-sm">See All Orders →</a>
            </div>
        @endif
    </div>


    {{-- DELETE ACCOUNT --}}
    <div id="delete" class="card-section">
        <h4 class="text-danger">Delete Account</h4>
        <p class="text-muted">This action is permanent and cannot be undone.</p>

        <form method="POST" action="{{ route('profile.destroy') }}"
            onsubmit="return confirm('Are you sure you want to delete your account permanently?');">
            @csrf
            @method('DELETE')

            <div class="mb-3">
                <label class="form-label fw-semibold">Enter Password to Confirm</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-danger px-4">Delete My Account</button>
        </form>
    </div>

</div>


{{-- SIMPLE TAB SCRIPT --}}
<script>
    const tabs = document.querySelectorAll('.tab-btn');
    const sections = document.querySelectorAll('.card-section');

    tabs.forEach(btn => {
        btn.addEventListener('click', () => {
            tabs.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            sections.forEach(sec => sec.classList.remove('active'));
            document.getElementById(btn.dataset.target).classList.add('active');
        });
    });
</script>

@endsection
