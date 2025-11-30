@extends('layouts.main')

@section('title', 'Shop - DigiMart')

@section('content')

<div class="container py-1">

    {{-- PAGE HEADER --}}
    <h2 class="fw-bold text-center mb-2" style="color:#2b2b2b;">
        Shop All Products
    </h2>

    <p class="text-center text-muted mb-4" style="font-size: 16px;">
        Browse our curated collection of premium electronics and gadgets.
    </p>

    {{-- SEARCH + CATEGORY FILTER --}}
    <form action="{{ route('shop') }}" method="GET" class="mb-4">
        <div class="d-flex justify-content-center gap-2" style="width: 100%;">

            {{-- Search Input --}}
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Search by product name..."
                   value="{{ request('search') }}"
                   style="max-width: 430px; height: 52px; border-radius: 8px;">

            {{-- CATEGORY DROPDOWN (DYNAMIC) --}}
            <select name="category" class="form-control"
                    style="max-width: 280px; height: 52px; border-radius: 8px;">

                <option value="">All Categories</option>

                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach

            </select>

            {{-- Search Button --}}
            <button class="btn btn-primary"
                    style="height: 52px; width: 160px; font-weight: 600; border-radius: 8px;">
                Search
            </button>

        </div>
    </form>

    <hr style="margin: 25px 0; opacity:0.2;">


    {{-- PRODUCT GRID --}}
    <div class="row g-4">

        @forelse ($products as $p)
        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100" style="transition:0.25s;">

                {{-- IMAGE --}}
                <img src="{{ asset($p->image) }}"
                     class="card-img-top p-3"
                     style="height:220px; object-fit:contain;"
                     alt="{{ $p->name }}">

                {{-- Card Body --}}
                <div class="card-body">

                    <h5 class="card-title mb-2" style="color:#222;">
                        {{ $p->name }}
                    </h5>

                    <p class="text-primary fw-bold mb-3">
                        ₱{{ number_format($p->price, 2) }}
                    </p>

                    <a href="{{ url('/product/'.$p->id) }}"
                       class="btn btn-outline-primary w-100"
                       style="border-radius: 5px;">
                        View Details
                    </a>

                </div>

            </div>

        </div>
        @empty

        {{-- No results found --}}
        <div class="text-center py-5 text-muted">
            <h5>No products found.</h5>
        </div>

        @endforelse

    </div>

</div>

@endsection
