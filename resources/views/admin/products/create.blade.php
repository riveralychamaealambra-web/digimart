@extends('admin.layouts.admin')

@section('title', 'Add Product')

@section('content')

<div class="card p-4 shadow-sm">

    <h3 class="mb-4">Add New Product</h3>

    <form action="/admin/products" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Product Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Price</label>
                <input type="number" min="1" name="price" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Stock</label>
                <input type="number" min="0" name="stock" class="form-control" required>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" rows="4" class="form-control"></textarea>
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">Product Image</label>
                <input type="file" name="image" class="form-control" required>
            </div>

        </div>

        <button class="btn btn-success px-4">Save Product</button>
        <a href="/admin/products" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection
