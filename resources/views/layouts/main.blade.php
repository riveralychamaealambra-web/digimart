<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiMart - @yield('title')</title>

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .nav-link.active {
            color: #ff8800 !important;
            font-weight: 600;
        }
        body {
            background: #f8f9fa;
        }

    :root {
        --bs-primary: #ff8800 !important;
        --bs-primary-rgb: 255, 136, 0 !important;
    }

    /* Buttons */
/* FIX text-primary color */
.text-primary {
    color: #ff8800 !important;
}

/* Orange Outline Button (text stays visible always) */
.btn-outline-primary {
    color: #ff8800 !important;
    border-color: #ff8800 !important;
    font-weight: 500;
}

/* On click or active state — keep text visible */
.btn-outline-primary:active,
.btn-outline-primary:focus,
.btn-outline-primary:hover {
    background-color: rgba(255, 136, 0, 0.15) !important; /* light orange */
    color: #ff8800 !important;
    border-color: #ff8800 !important;
}

    /* Active nav link */
    .nav-link.active {
        color: #ff8800 !important;
        font-weight: 600;
    }

    /* Card hover (optional) */
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 20px rgba(255, 136, 0, 0.25);
    }

    .cart-badge {
    position: absolute;
    top: -5px;
    right: -10px;
    background: #ff3b30; /* red */
    color: white;
    font-size: 11px;
    font-weight: bold;
    padding: 2px 6px;
    border-radius: 50%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg shadow-sm bg-white">
        <div class="container">

            <a class="navbar-brand fw-bold" href="/" style="color:#ff8800; font-size:26px;">
                DigiMart
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('shop') ? 'active' : '' }}" href="/shop">Shop</a>
                    </li>

                    <li class="nav-item position-relative">
<a class="nav-link {{ request()->is('cart') ? 'active' : '' }}" href="/cart">
    Cart

    @php
        $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('qty');
    @endphp

    @if($cartCount > 0)
    <span class="cart-badge">
        {{ $cartCount }}
    </span>
    @endif
</a>


</li>


                    @guest
                        <li class="nav-item ms-3">
                            <a href="/login" class="btn btn-outline-primary px-4">Login</a>
                        </li>

                        <li class="nav-item ms-2">
                            <a href="/register" class="btn btn-primary text-white px-4"
                               style="background:#ff8800; border:none;">
                                Register
                            </a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item dropdown ms-3">
                            <a class="nav-link dropdown-toggle fw-semibold" href="#" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li><a class="dropdown-item" href="/profile">Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
<form id="userLogoutForm" action="/logout" method="POST">
    @csrf
    <button type="button"
            class="dropdown-item text-danger"
            onclick="confirmLogoutUser()">
        Logout
    </button>
</form>

<script>
function confirmLogoutUser() {
    if (confirm('Are you sure you want to log out?')) {
        document.getElementById('userLogoutForm').submit();
    }
}
</script>

                                </li>
                            </ul>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container py-5">
        @yield('content')
    </div>

    @include('layouts.footer')


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
