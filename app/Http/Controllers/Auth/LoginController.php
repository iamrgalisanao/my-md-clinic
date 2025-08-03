<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)->first();
        if ($user && $user->locked_until && Carbon::now()->lt($user->locked_until)) {
            return back()->withErrors(['email' => 'Account is locked. Try again later.']);
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->has('remember'))) {
            $user->failed_login_attempts = 0;
            $user->locked_until = null;
            $user->save();
            return redirect()->route('dashboard');
        } else {
            if ($user) {
                $user->failed_login_attempts++;
                if ($user->failed_login_attempts >= 5) {
                    $user->locked_until = Carbon::now()->addMinutes(15);
                }
                $user->save();
            }
            return back()->withErrors(['email' => 'Invalid credentials.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
