<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LoginLockout;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private readonly LoginLockout $lockout)
    {
    }

    /**
     * Issue a Sanctum personal access token.
     *
     * Applies the same lockout rules as the web login.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['sometimes', 'string', 'max:100'],
        ]);

        if ($this->lockout->isLocked($credentials['email'])) {
            return $this->lockedResponse();
        }

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            $this->lockout->recordFailure($credentials['email'], $request);

            if ($this->lockout->isLocked($credentials['email'])) {
                return $this->lockedResponse();
            }

            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        $this->lockout->clear($credentials['email']);

        if (!$user->hasVerifiedEmail()) {
            return response()->json(['message' => __('Your email address is not verified.')], 403);
        }

        $token = $user->createToken($credentials['device_name'] ?? 'react-ui')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $this->userPayload($user),
        ]);
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json(['user' => $this->userPayload($request->user())]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => __('Logged out.')]);
    }

    /**
     * @return array<string, mixed>
     */
    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];
    }

    private function lockedResponse(): JsonResponse
    {
        return response()->json([
            'message' => __('Too many failed login attempts. Please try again later.'),
        ], 429);
    }
}
