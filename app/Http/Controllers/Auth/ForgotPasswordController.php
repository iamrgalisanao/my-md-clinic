<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm(): View
    {
        return view('auth.passwords.email');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        // Deliberately ignore the broker status: the response must be the same
        // whether or not an account exists for this email.
        Password::sendResetLink($request->only('email'));

        return back()->with('status', __('If an account exists for that email, a password reset link has been sent.'));
    }
}
