<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rule;
use App\Mail\AdminApprovalRequestMail;
use App\Mail\UserPendingApprovalMail;

class RegisterController extends Controller
{
    public function showSignupForm()
    {
        return view('signup');
    }

    public function signup(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}0-9._%+-]+@parsu\.edu\.ph$/u',
                Rule::unique('users', 'email')->where(function ($query) use ($request) {
                    return $query->where('role', $request->input('role'));
                }),
            ],
            'role' => 'required|in:Dean,Faculty,Evaluator',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            // approved_at remains null (pending)
        ]);

        // Build signed approval/rejection URLs for admins
        $approveUrl = URL::temporarySignedRoute('accounts.approve', now()->addDays(7), ['user' => $user->id]);
        $rejectUrl  = URL::temporarySignedRoute('accounts.reject',  now()->addDays(7), ['user' => $user->id, 'reason' => 'Not part of faculty']);

        // Determine admin recipients
        $adminEmails = array_filter(array_map('trim', explode(',', (string) env('ADMIN_APPROVER_EMAILS', ''))));
        if (empty($adminEmails) && env('MAIL_FROM_ADDRESS')) {
            $adminEmails = [env('MAIL_FROM_ADDRESS')];
        }

        foreach ($adminEmails as $adminEmail) {
            Mail::to($adminEmail)->send(new AdminApprovalRequestMail($user, $approveUrl, $rejectUrl));
        }

        // Notify user their request is pending approval
        Mail::to($user->email)->send(new UserPendingApprovalMail($user));

        // Redirect to login with a flash flag + name for the themed modal
        return redirect()
            ->route('login')
            ->with('status', 'signup-pending-approval')
            ->with('pending_name', $user->name);
    }
}