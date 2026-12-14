<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ResetPassword;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showForm()
    {
        return view('auth.forgot-password');
    }

    public function send(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No account found with that email address.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user->is_active) {
            return back()->withInput()->with('error', 'Your account is not yet verified. Please check your inbox and click the verification link first.');
        }

        $newPassword = strval(random_int(100000, 999999));
        $user->update(['password' => \Illuminate\Support\Facades\Hash::make($newPassword)]);

        Mail::to($user->email)->send(new ResetPassword($user, $newPassword));

        return back()->with('success', 'A new password has been sent to ' . $user->email . '. Please check your email.');
    }
}
