<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigiMart Admin - @yield('title')</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f0f2f5;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0; left: 0;
            background: #ffffff;
            border-right: 1px solid #ddd;
            padding-top: 20px;
            transition: 0.3s ease;
        }

        .sidebar-header {
            text-align: center;
            font-size: 24px;
            font-weight: 800;
            color: #ff8c00;
            margin-bottom: 25px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 25px;
            color: #333;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
            font-size: 15px;
        }

        .sidebar a:hover {
            background: #ff8c00;
            color: white;
            padding-left: 30px;
        }

        .active-link {
            background: #ff8c00;
            color: white !important;
        }

        .sidebar a i {
            font-size: 18px;
        }

        /* MAIN CONTENT */
        .content {
            margin-left: 260px;
            padding: 25px;
        }

        /* TOP NAV */
        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        /* STAT CARDS */
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .stat-label {
            font-size: 18px;
            font-weight: 600;
            color: #444;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: #ff8c00;
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <div class="sidebar-header">
            DigiMart Admin
        </div>

        <a href="/admin" class="{{ request()->is('admin') ? 'active-link' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active-link' : '' }}">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <a href="/admin/categories" class="{{ request()->is('admin/categories*') ? 'active-link' : '' }}">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="/admin/orders" class="{{ request()->is('admin/orders*') ? 'active-link' : '' }}">
            <i class="bi bi-cart-check"></i> Orders
        </a>

        <a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active-link' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>

        <hr>

<a href="#"
   onclick="event.preventDefault(); 
            if (confirm('Are you sure you want to log out?')) {
                document.getElementById('adminLogoutForm').submit();
            }"
   class="text-danger"
   style="display:flex; align-items:center; gap:12px; padding:14px 25px; font-weight:500;">
    <i class="bi bi-box-arrow-right"></i> Logout
</a>


<form id="adminLogoutForm" action="{{ route('admin.logout') }}" method="POST" class="d-none">
    @csrf
</form>





    </div>

    {{-- MAIN CONTENT --}}
    <div class="content">

        {{-- TOP BAR --}}


        @yield('content')

    </div>

</body>
</html>
