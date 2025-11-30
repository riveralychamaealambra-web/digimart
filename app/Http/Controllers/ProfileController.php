<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Order;

class ProfileController extends Controller
{
    /**
     * Display the profile page.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // Load 3 recent orders
        $orders = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('profile.edit', compact('user', 'orders'));
    }

    /**
     * Update the user's information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'birthdate'    => $request->birthdate,
            'address_line' => $request->address_line,
            'city'         => $request->city,
            'province'     => $request->province,
            'zip'          => $request->zip,
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account WITH PASSWORD CONFIRMATION.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Must match user's current password
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        // Delete user & all their records
        $user->delete();

        // Clear session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to login page
        return redirect('/login')->with('status', 'account-deleted');
    }
}
