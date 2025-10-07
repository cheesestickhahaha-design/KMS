<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'role' => ['required', 'in:Dean,Faculty,Evaluator'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password', 'role');

        $user = User::where('email', $request->email)
            ->where('role', $request->role)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found for that email and role.',
            ])->withInput($request->only('email', 'role'));
        }

        if ($user->isRejected()) {
            return back()->withErrors([
                'email' => 'Your registration was not approved.',
            ])->withInput($request->only('email', 'role'));
        }

        if ($user->isDisabled()) {
            return back()->withErrors([
                'email' => 'Your account has been disabled. Please contact an administrator.',
            ])->withInput($request->only('email', 'role'));
        }

        if (!$user->isApproved()) {
            return back()->withErrors([
                'email' => 'Your account is pending approval. Please check your email.',
            ])->withInput($request->only('email', 'role'));
        }

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
            'role' => $credentials['role'],
            'disabled_at' => null,
        ])) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'Dean') return redirect('/dean-dashboard');
            if ($role === 'Faculty') return redirect('/faculty-dashboard');
            if ($role === 'Evaluator') return redirect('/evaluator-dashboard');

            return redirect('/');
        }

        return back()->withErrors([
            'password' => 'Incorrect password. Please try again.',
        ])->withInput($request->only('email', 'role'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('dashboard');
    }
}