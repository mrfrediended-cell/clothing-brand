<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function edit(User $user)
    {
        return view('admin.edit-user', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,user',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users')->with('status', 'User updated successfully.');
    }

    public function toggleBan(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->withErrors(['ban' => 'You cannot ban yourself.']);
        }

        $user->is_banned = !$user->is_banned;
        $user->save();

        $status = $user->is_banned ? 'User has been banned.' : 'User has been unbanned.';
        return redirect()->back()->with('status', $status);
    }
}
