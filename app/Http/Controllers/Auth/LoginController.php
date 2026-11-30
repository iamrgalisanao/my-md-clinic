<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\LoginLockout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(private readonly LoginLockout $lockout)
    {
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $this->ensureNotLocked($credentials['email']);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            $this->lockout->recordFailure($credentials['email'], $request);
            $this->ensureNotLocked($credentials['email']);

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $this->lockout->clear($credentials['email']);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function ensureNotLocked(string $email): void
    {
        $until = $this->lockout->lockedUntil($email);

        if ($until !== null) {
            throw ValidationException::withMessages([
                'email' => __('Too many failed login attempts. Please try again in :minutes minutes.', [
                    'minutes' => max(1, (int) ceil(now()->diffInSeconds($until) / 60)),
                ]),
            ]);
        }
    }
}
