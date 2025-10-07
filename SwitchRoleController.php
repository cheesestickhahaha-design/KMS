<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SwitchRoleController extends Controller
{
    public function switch(Request $request)
    {
        $request->validate([
            'role' => ['required', 'in:Dean,Faculty,Evaluator'],
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->hasRole($request->role)) {
            return back()->with('error', 'You do not have the selected role.');
        }

        $user->switchRole($request->role);

        if ($user->role === 'Dean') {
            return redirect()->route('dean.dashboard')->with('success', 'Switched to Dean role.');
        }
        if ($user->role === 'Faculty') {
            return redirect()->route('faculty.dashboard')->with('success', 'Switched to Faculty role.');
        }
        if ($user->role === 'Evaluator') {
            return redirect()->route('evaluator.dashboard')->with('success', 'Switched to Evaluator role.');
        }

        return redirect()->route('dashboard')->with('success', 'Role switched.');
    }

    public function add(Request $request)
    {
        $request->validate([
            'role' => ['required', 'in:Dean,Faculty,Evaluator'],
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $newRole = $request->role;
        $existing = $user->availableRoles();
        if (in_array($newRole, $existing, true)) {
            return back()->with('error', 'Role already added to your account.');
        }

        $updatedRoles = array_values(array_unique(array_merge($existing, [$newRole])));
        $user->roles = $updatedRoles;
        $user->save();

        return back()->with('success', $newRole.' role successfully added to your account.');
    }
}
