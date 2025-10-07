<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'This email is not registered. Please sign up first.',
            ])->withInput($request->only('email'));
        }

        if ($user->isRejected()) {
            return back()->withErrors([
                'email' => 'Your registration was not approved.',
            ])->withInput($request->only('email'));
        }

        if ($user->isDisabled()) {
            return back()->withErrors([
                'email' => 'Your account has been disabled. Please contact an administrator.',
            ])->withInput($request->only('email'));
        }

        if (!$user->isApproved()) {
            return back()->withErrors([
                'email' => 'Your account is pending approval. Please check your email.',
            ])->withInput($request->only('email'));
        }

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'disabled_at' => null,
        ])) {
            $request->session()->regenerate();

            $authUser = Auth::user();
            $role = $authUser->role;

            // Ensure active role is one of the user's assigned roles
            if (!$authUser->hasRole($role)) {
                $roles = $authUser->availableRoles();
                $role = $roles[0] ?? null;
                if ($role) {
                    $authUser->role = $role;
                    $authUser->save();
                }
            }

            if ($role === 'Dean') return redirect()->route('dean.dashboard');
            if ($role === 'Faculty') return redirect()->route('faculty.dashboard');
            if ($role === 'Evaluator') return redirect()->route('evaluator.dashboard');

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'password' => 'Incorrect password. Please try again.',
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('dashboard');
    }
}