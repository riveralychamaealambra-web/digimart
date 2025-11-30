<div class="card-section mb-4">
    <h4 class="text-danger">Delete Account</h4>
    <p class="text-muted">
        This action cannot be undone. Your account and all data will be permanently removed.
    </p>

    <form method="POST" action="{{ route('profile.destroy') }}"
        onsubmit="return confirm('Are you sure you want to permanently delete your account? This cannot be undone.');">

        @csrf
        @method('DELETE')

        <!-- Password input required for deletion -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Enter Password to Confirm</label>
            <input type="password" name="password" class="form-control" required>

            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button class="btn btn-danger px-4">Delete My Account</button>
    </form>
</div>
