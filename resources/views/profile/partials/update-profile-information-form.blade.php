<div class="card-section mb-4">
    <h4>Personal Information</h4>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label class="form-label fw-semibold">Full Name</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $user->name) }}" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email) }}" required>
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror

            {{-- Email Verification --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2">
                    <p class="text-muted small">Your email address is unverified.</p>

                    <button form="send-verification"
                        class="btn btn-link p-0 small"
                        style="text-decoration: underline;">
                        Resend verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="text-success small">A new verification link has been sent.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Mobile Number</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone', $user->phone) }}" placeholder="09XXXXXXXXX">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Birthdate</label>
            <input type="date" name="birthdate" class="form-control"
                   value="{{ old('birthdate', $user->birthdate) }}">
        </div>

        <hr class="my-4">

<h5 class="mb-3">Delivery Address</h5>

<div class="mb-3">
    <label class="form-label">Address Line</label>
    <input type="text"
           class="form-control"
           name="address_line"
           value="{{ $user->address_line }}">
</div>

<div class="mb-3">
    <label class="form-label">City</label>
    <input type="text"
           class="form-control"
           name="city"
           value="{{ $user->city }}">
</div>

<div class="mb-3">
    <label class="form-label">Province</label>
    <input type="text"
           class="form-control"
           name="province"
           value="{{ $user->province }}">
</div>

<div class="mb-3">
    <label class="form-label">ZIP Code</label>
    <input type="text"
           class="form-control"
           name="zip"
           value="{{ $user->zip }}">
</div>


        <button class="btn-main">Save Changes</button>

        @if (session('status') === 'profile-updated')
            <span class="text-success ms-2">Saved.</span>
        @endif
    </form>
</div>
