@extends('admin.layouts.admin')

@section('title', 'Edit Product')

@section('content')

<div class="card p-4 shadow-sm">

    <h3 class="mb-4">Edit Product</h3>

    <form action="/admin/products/{{ $product->id }}/update" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Category</label>
                <select name="category_id" class="form-control" required>
                    @foreach ($categories as $c)
                    <option value="{{ $c->id }}" {{ $c->id == $product->category_id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Price</label>
                <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Stock</label>
                <input type="number" name="stock" value="{{ $product->stock }}" class="form-control" required>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" rows="4" class="form-control">{{ $product->description }}</textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Current Image</label><br>
                <img src="{{ asset($product->image) }}" width="120" class="mb-3 rounded">

                <input type="file" name="image" class="form-control">
                <small class="text-muted">Upload if you want to replace</small>
            </div>

        </div>

        <button class="btn btn-warning px-4">Update Product</button>
        <a href="/admin/products" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection
