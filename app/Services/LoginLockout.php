<?php

namespace App\Services;

use App\Models\FailedLogin;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Account lockout: 5 failed attempts within the window lock the email for
 * 15 minutes.
 *
 * Lockout is tracked per email in the `failed_logins` table rather than on
 * the user row, so unknown and known emails behave identically and the
 * responses cannot be used to discover which accounts exist. Every failure
 * is also an audit record (email, IP, user agent, time).
 */
class LoginLockout
{
    public const MAX_ATTEMPTS = 5;
    public const LOCKOUT_MINUTES = 15;

    public function isLocked(string $email): bool
    {
        return $this->lockedUntil($email) !== null;
    }

    public function lockedUntil(string $email): ?CarbonInterface
    {
        $recent = FailedLogin::query()
            ->where('email', $this->normalize($email))
            ->where('attempted_at', '>=', Carbon::now()->subMinutes(self::LOCKOUT_MINUTES))
            ->orderByDesc('attempted_at')
            ->limit(self::MAX_ATTEMPTS)
            ->pluck('attempted_at');

        if ($recent->count() < self::MAX_ATTEMPTS) {
            return null;
        }

        // Locked for 15 minutes after the most recent failure that tripped the limit.
        return Carbon::parse($recent->first())->addMinutes(self::LOCKOUT_MINUTES);
    }

    public function recordFailure(string $email, Request $request): void
    {
        $email = $this->normalize($email);

        FailedLogin::create([
            'email' => $email,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
            'attempted_at' => Carbon::now(),
        ]);

        $lockedUntil = $this->lockedUntil($email);

        // Mirror state onto the user row (if any) so admins can see it.
        User::query()->where('email', $email)->update([
            'failed_login_attempts' => min(255, $this->recentFailures($email)),
            'locked_until' => $lockedUntil,
        ]);
    }

    /**
     * Clear the lock after a successful login, or when an admin unlocks the account.
     */
    public function clear(string $email): void
    {
        $email = $this->normalize($email);

        FailedLogin::query()
            ->where('email', $email)
            ->where('attempted_at', '>=', Carbon::now()->subMinutes(self::LOCKOUT_MINUTES))
            ->delete();

        User::query()->where('email', $email)->update([
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ]);
    }

    private function recentFailures(string $email): int
    {
        return FailedLogin::query()
            ->where('email', $email)
            ->where('attempted_at', '>=', Carbon::now()->subMinutes(self::LOCKOUT_MINUTES))
            ->count();
    }

    private function normalize(string $email): string
    {
        return Str::lower(trim($email));
    }
}
