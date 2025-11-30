@extends('layouts.main')

@section('content')

<div class="container py-1">

    {{-- HERO SECTION --}}
    <div class="row align-items-center mb-5">

        {{-- TEXT SIDE --}}
        <div class="col-lg-6">

            <h1 class="display-4 fw-bold mb-3" style="letter-spacing: -1px; color:#2b2b2b;">
                Welcome to <span class="text-primary">DigiMart</span>
            </h1>

            <p class="lead text-muted mb-4 hero-section-text">
                Your trusted online store for premium electronics offering
                high-quality gadgets, cameras, smart devices, and accessories
                at competitive prices.
            </p>

            {{-- highlight banner --}}
            <div class="p-3 rounded mb-4 shadow-sm"
                style="background:#fff; border-left:4px solid #ff8800;">
                <strong class="text-dark">Special Offer:</strong>
                Enjoy <span class="fw-bold text-primary">exclusive monthly discounts</span>
                on selected premium items.
            </div>

            <a href="/shop" class="btn btn-primary btn-lg px-4 shadow-sm">
                Shop Now
            </a>

        </div>

        {{-- IMAGE --}}
        <div class="col-lg-6 text-center">
            <div class="position-relative d-inline-block">

                <img src="{{ asset('images/carousel-1.jpg') }}"
                    class="img-fluid rounded shadow hero-image"
                    style="max-height:360px; object-fit:cover;">

                <div style="
                    position:absolute;
                    bottom:15px;
                    left:15px;
                    background:#ff8800;
                    color:white;
                    padding:6px 14px;
                    border-radius:6px;
                    font-size:14px;
                    box-shadow:0 3px 10px rgba(0,0,0,0.2);
                ">
                    Limited-Time Discount
                </div>

            </div>
        </div>

    </div>


    {{-- FEATURED PRODUCTS --}}
    <h2 class="fw-bold mb-4" style="color:#2b2b2b;">Featured Products</h2>
    <div class="row g-4">

        @foreach ($products as $p)
        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100" style="transition:0.25s;">

                {{-- FIXED IMAGE PATH --}}
                <img src="{{ asset($p->image) }}"
                     class="card-img-top p-3"
                     style="height:220px; object-fit:contain;"
                     alt="{{ $p->name }}">

                <div class="card-body">

                    <h5 class="card-title mb-2">{{ $p->name }}</h5>

<p class="text-primary fw-bold mb-3">
    ${{ number_format($p->price, 2) }}
</p>


                    <a href="/product/{{ $p->id }}"
                       class="btn btn-outline-primary w-100">
                        View Details
                    </a>

                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection
