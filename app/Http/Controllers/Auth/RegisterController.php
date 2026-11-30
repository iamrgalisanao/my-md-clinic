<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Staff account creation. Admin-only (see routes/auth.php and StoreUserRequest).
 */
class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register', ['roles' => User::STAFF_ROLES]);
    }

    public function register(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $user->role = $data['role'];
        $user->save();

        // Sends the email verification link (MustVerifyEmail).
        event(new Registered($user));

        return redirect()
            ->route('register.form')
            ->with('status', __('User :email created. A verification email has been sent.', ['email' => $user->email]));
    }
}
