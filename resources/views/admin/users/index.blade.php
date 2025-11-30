@extends('admin.layouts.admin')

@section('title', 'Users')

@section('content')

<div class="bg-white shadow-sm p-4 rounded-3 mb-4">
    <h3 class="fw-bold m-0">Users</h3>
    <p class="text-muted m-0" style="font-size: 17px;">List of all customers registered in DigiMart.</p>
</div>

<div class="bg-white shadow-sm p-4 rounded-3">

    <table class="table align-middle table-hover">
        <thead>
            <tr style="background:#f8f9fa;">
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Registered</th>
                <th class="text-center">Actions</th>
            </tr>
        </thead>

        <tbody>

            @foreach($users as $user)
            <tr class="border-bottom">

                <td class="fw-bold">{{ $user->id }}</td>

                <td>{{ $user->name }}</td>

                <td>{{ $user->email }}</td>

                <td>{{ $user->created_at->format('M d, Y - h:i A') }}</td>

                <td class="text-center">

                    {{-- VIEW --}}
                    <a href="{{ route('admin.users.view', $user->id) }}"
                       class="btn btn-primary btn-sm px-3">
                        View
                    </a>

                    {{-- DELETE --}}
                    <form action="{{ route('admin.users.delete', $user->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this user?');">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm px-3">
                            Delete
                        </button>
                    </form>

                </td>

            </tr>
            @endforeach

        </tbody>
    </table>

</div>

@endsection
