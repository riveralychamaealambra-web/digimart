@extends('layouts.main')

@section('content')

<div class="container py-1 d-flex justify-content-center">

    <div class="card shadow-lg border-0" style="max-width: 450px; width:100%; border-radius:12px;">

        {{-- HEADER --}}
        <div class="text-center p-4">
            <h2 class="fw-bold" style="color:#ff8800;">DigiMart</h2>
            <p class="text-muted m-0">Login to your account</p>
        </div>

        <div class="card-body px-4 pb-4">

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- EMAIL --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        placeholder="Enter your email" required autofocus>
                    @error('email')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Enter your password" required>
                    @error('password')
                        <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>

                {{-- LOGIN BUTTON --}}
                <button type="submit"
                    class="btn w-100 text-white fw-bold"
                    style="background:#ff8800; font-size:16px; border-radius:8px;">
                    Login
                </button>

                {{-- SOCIAL LOGINS --}}
                <div class="text-center mt-4">

                    {{-- GOOGLE --}}
                    <a href="/auth/google"
                       class="btn w-100 mb-2 border d-flex align-items-center justify-content-center"
                       style="background:white; border-radius:8px;">
                        <img src="https://img.icons8.com/color/20/google-logo.png" class="me-2">
                        Login with Google
                    </a>

                {{-- FORGOT PASSWORD --}}
                <div class="mt-3 text-center">
                    <a href="{{ route('password.request') }}" class="text-primary small">
                        Forgot Password?
                    </a>
                </div>

                {{-- REGISTER LINK --}}
                <div class="mt-4 text-center">
                    <span class="text-muted small">Don't have an account?</span>
                    <a href="{{ route('register') }}" class="fw-bold text-primary">Register</a>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- SWEETALERT SUCCESS TOAST --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if(session('success'))
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    @endif
</script>

@endsection
