<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'DESC')->get();
        return view('admin.users.index', compact('users'));
    }

    // VIEW USER DETAILS
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.view', compact('user'));
    }

    // DELETE USER
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting admin account
        if ($user->is_admin == 1) {
            return back()->with('error', 'You cannot delete an admin account.');
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }
}
