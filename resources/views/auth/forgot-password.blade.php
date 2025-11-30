@extends('layouts.main')

@section('title', 'Forgot Password')

@section('content')

<div class="container py-5" style="max-width: 480px;">

    <h3 class="fw-bold mb-4 text-center">Forgot Password</h3>

    <p class="text-muted mb-4 text-center">
        Enter your email and we'll send you a link to reset your password.
    </p>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="Enter your email"
                   required autofocus>

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="btn btn-primary w-100 py-2">
            Send Reset Link
        </button>

        {{-- Back to Login --}}
        <div class="text-center mt-3">
            <a href="/login" class="text-decoration-none">← Back to Login</a>
        </div>

    </form>

</div>

@endsection
