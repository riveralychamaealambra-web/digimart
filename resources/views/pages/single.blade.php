@extends('layouts.main')

@section('title', $product->name . ' - DigiMart')

@section('content')

<div class="container py-1">

    {{-- PRODUCT SECTION --}}
    <div class="row align-items-start g-5">

        {{-- PRODUCT IMAGE --}}
        <div class="col-lg-5 text-center">
            <div class="p-4 border rounded shadow-sm bg-white">
                <img src="{{ asset($product->image) }}"
                     class="img-fluid"
                     style="max-height: 350px; object-fit: contain;">
            </div>
        </div>

        {{-- PRODUCT DETAILS --}}
        <div class="col-lg-7">

            {{-- Product Name --}}
            <h2 class="fw-bold mb-2" style="color:#2b2b2b;">
                {{ $product->name }}
            </h2>

{{-- Category --}}
<p class="text-muted mb-2">
    Category: <strong style="color:#ff8800;">{{ $category }}</strong>
</p>


            {{-- Price --}}
            <h3 class="fw-bold mt-2 mb-3"
                style="font-size: 30px; color:#ff8800;">
                ${{ number_format($product->price, 2) }}
            </h3>

            {{-- Description --}}
            <p class="text-muted" style="max-width: 650px; font-size: 16px;">
                {{ $product->description }}
            </p>

            {{-- Quantity and Add to Cart --}}
            <div class="mt-4">

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf

                    <label class="fw-semibold">Quantity:</label>

                    <input type="number"
                           name="qty"
                           value="1"
                           min="1"
                           class="form-control d-inline-block"
                           style="width:120px; height:45px; margin-left:10px;">

                    <button type="submit"
                            class="btn btn-warning btn-lg mt-3 w-100"
                            style="background:#ff8800; border:none; border-radius:6px;">
                        Add to Cart
                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- Divider --}}
    <hr class="my-5" style="opacity:0.15;">


    {{-- RELATED PRODUCTS --}}
    <h4 class="fw-bold mb-4" style="color:#2b2b2b;">Related Products</h4>

    <div class="row g-4">

        @foreach ($related as $r)
        <div class="col-md-3">

            <div class="card shadow-sm border-0 h-100" style="transition:0.25s;">

                {{-- Image --}}
                <img src="{{ asset($r->image) }}"
                     class="card-img-top p-3"
                     style="height:200px; object-fit:contain;">

                <div class="card-body text-center">

                    <h6 class="mb-2 fw-semibold">{{ $r->name }}</h6>

                    <p class="fw-bold mb-3" style="color:#ff8800;">
                        ${{ number_format($r->price, 2) }}
                    </p>

                    <a href="/product/{{ $r->id }}"
                       class="btn btn-outline-primary w-100 btn-sm"
                       style="border-color:#ff8800; color:#ff8800;">
                        View Details
                    </a>

                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

@endsection
