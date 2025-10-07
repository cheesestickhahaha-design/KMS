<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class FacultySettingsController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email,' . $user->id,
            'password'        => 'nullable|string|min:6',
            'campus'          => 'nullable|string|max:255',
            'college'         => 'nullable|string|max:255',
            'department'      => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:51200' // 50MB = 50 * 1024 KB = 51200 KB
        ]);

        // Update text fields
        $user->name       = $request->name;
        $user->email      = $request->email;
        $user->campus     = $request->campus;
        $user->college    = $request->college;
        $user->department = $request->department;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old picture if exists
            if ($user->profile_picture && file_exists(public_path('profile_pictures/' . $user->profile_picture))) {
                unlink(public_path('profile_pictures/' . $user->profile_picture));
            }

            $filename = time() . '.' . $request->profile_picture->getClientOriginalExtension();
            $request->profile_picture->move(public_path('profile_pictures'), $filename);
            $user->profile_picture = $filename;
        }

        $user->save();

        return redirect()->route('settings.faculty')->with('success', 'Profile updated successfully.');
    }
}