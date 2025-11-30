@extends('admin.layouts.admin')

@section('title', 'Categories')

@section('content')

    {{-- FIRST CARD --}}
    <div class="bg-white p-4 shadow-sm rounded-4 mb-4 ">

        <h3 class="fw-bold m-0">Add New Category</h3>
        <p class="text-muted m-0" style="font-size: 17px;">Manage all category in your store.</p>
        <br>

        <form action="/admin/categories" method="POST">
            @csrf
            <div class="d-flex">
                <input type="text" name="name" placeholder="Category name" class="form-control" required>
                <button class="btn btn-primary ms-2">Add</button>
            </div>
        </form>
     </div>

    {{-- SECOND CARD --}}
    <div class="bg-white p-4 rounded-4 shadow-sm">

        <h4 class="mb-3">Category List</h4>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th width="50">ID</th>
                    <th>Name</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($categories as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->name }}</td>
                    <td>
                        <form action="/admin/categories/{{ $c->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

@endsection
