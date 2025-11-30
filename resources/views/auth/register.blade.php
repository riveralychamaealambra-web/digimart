@extends('layouts.main')

@section('content')

<div class="container py-1 d-flex justify-content-center">

    <div class="card shadow-lg border-0" style="max-width: 450px; width:100%; border-radius:12px;">

        {{-- HEADER --}}
        <div class="text-center p-4">
            <h2 class="fw-bold" style="color:#ff8800;">DigiMart</h2>
            <p class="text-muted mb-0">Create your DigiMart account</p>
        </div>

        <div class="card-body px-4 pb-4">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- NAME --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Enter your full name" required>
                    @error('name')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Enter your email" required>
                    @error('email')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Create a password" required>
                    @error('password')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- CONFIRM PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           placeholder="Confirm your password" required>
                </div>

                {{-- REGISTER BUTTON --}}
                <button type="submit"
                        class="btn w-100 text-white fw-bold"
                        style="background:#ff8800; border-radius:8px; font-size:16px;">
                    Create Account
                </button>

                <hr class="my-4">

                {{-- SOCIAL SIGNUP --}}
                <p class="text-center text-muted small mb-2">Or sign up with</p>

                <div class="d-flex flex-column gap-2">

                    {{-- GOOGLE --}}
                    <a href="/auth/google"
                       class="btn btn-light border fw-semibold d-flex align-items-center justify-content-center"
                       style="border-radius:8px;">
                        <img src="https://img.icons8.com/color/20/google-logo.png" class="me-2">
                        Sign up with Google
                    </a>

                {{-- LOGIN LINK --}}
                <div class="mt-4 text-center">
                    <span class="text-muted small">Already have an account?</span>
                    <a href="{{ route('login') }}" class="fw-bold text-primary">Login</a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
