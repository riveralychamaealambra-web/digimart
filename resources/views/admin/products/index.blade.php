@extends('admin.layouts.admin')

@php use Illuminate\Support\Str; @endphp

@section('title', 'Product List')

@section('content')

{{-- PAGE HEADER --}}
<div class="bg-white shadow-sm p-4 rounded-4 mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h3 class="fw-bold m-0" style="color:#232323;">Product List</h3>
        <p class="text-muted m-0" style="font-size: 17px;">Manage all products in your store.</p>
    </div>

    <a href="{{ route('admin.products.create') }}" 
       class="btn btn-primary px-4 py-2"
       style="font-weight: 600; border-radius: 8px;">
       + Add Product
    </a>
</div>


{{-- TABLE CARD --}}
<div class="bg-white shadow-sm p-4 rounded-4">

    <table class="table align-middle table-hover">
        <thead>
            <tr style="background:#f8f9fa;">
                <th class="py-3">ID</th>
                <th class="py-3">Image</th>
                <th class="py-3">Name</th>
                <th class="py-3">Category</th>
                <th class="py-3">Price</th>
                <th class="py-3">Stock</th>
                <th class="py-3 text-center">Actions</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($products as $p)
            <tr class="border-bottom">

                <td class="fw-semibold">{{ $p->id }}</td>

                {{-- 🔥 FIXED IMAGE PATH --}}
<td>
    @php
        $img = $p->image;

        // If OLD image (images/product-1.png)
        if (Str::startsWith($img, 'images/')) {
            $img = $img;
        }
        // If NEW uploaded image (products/xxxx.png)
        else {
            $img = 'storage/' . $img;
        }
    @endphp

    <img src="{{ asset($img) }}"
         style="width:55px; height:55px; object-fit:cover; border-radius:6px; border:1px solid #eee;">
</td>


                <td class="fw-semibold" style="color:#333;">
                    {{ $p->name }}
                </td>

                <td>
                    <span class="badge bg-secondary px-3 py-2">
                        {{ $p->category->name ?? 'No Category' }}
                    </span>
                </td>

                <td class="fw-bold text-success">
                    ${{ number_format($p->price, 2) }}
                </td>

                <td>{{ $p->stock }}</td>

                <td class="text-center">

                    {{-- Edit Button --}}
                    <a href="{{ route('admin.products.edit', $p->id) }}"
                       class="btn btn-warning btn-sm px-3"
                       style="font-weight:600; border-radius:6px;">
                       Edit
                    </a>

                    {{-- Delete Button --}}
                    <form action="{{ route('admin.products.delete', $p->id) }}" 
                          method="POST" 
                          class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm px-3" style="font-weight:600; border-radius:6px;">
                            Delete
                        </button>
                    </form>

                </td>

            </tr>
            @endforeach

        </tbody>
    </table>

    {{-- Empty State --}}
    @if ($products->count() == 0)
        <div class="text-center py-4 text-muted">
            <h6>No products found.</h6>
        </div>
    @endif

</div>

@endsection
