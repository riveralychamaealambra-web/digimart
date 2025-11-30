<header>
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/" style="font-family: Poppins; font-size: 28px;">
                Digi<span style="color: var(--bs-primary)">Mart</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
               <ul class="navbar-nav ms-auto">

    <li class="nav-item">
<a class="nav-link {{ request()->routeIs('home') ? 'text-primary fw-bold' : '' }}"
   href="{{ route('home') }}">
    Home
</a>
    </li>

    <li class="nav-item">
<a class="nav-link {{ request()->routeIs('shop') ? 'text-primary fw-bold' : '' }}"
   href="{{ route('shop') }}">
    Shop
</a>

    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('cart') ? 'text-primary fw-bold' : '' }}" href="{{ route('cart') }}">
            Cart
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('checkout') ? 'text-primary fw-bold' : '' }}" href="{{ route('checkout') }}">
            Checkout
        </a>
    </li>

</ul>

            </div>
        </div>
    </nav>
</header>
