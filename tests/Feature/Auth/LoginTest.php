<?php

namespace Tests\Feature\Auth;

use App\Models\FailedLogin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_guests_to_login(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk();
    }

    public function test_user_can_log_in_and_reach_dashboard(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk()->assertSee($user->name);
    }

    public function test_unverified_user_is_sent_to_verification_notice(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('verification.notice'));
        $this->actingAs($user)->get(route('verification.notice'))->assertOk();
    }

    public function test_wrong_password_is_rejected_and_recorded(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))
            ->post(route('login.attempt'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseHas('failed_logins', ['email' => $user->email]);
    }

    public function test_account_locks_after_five_failures_even_with_correct_password(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; ++$i) {
            $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'Too many failed login attempts. Please try again in 15 minutes.']);
        $this->assertGuest();
        $this->assertNotNull($user->fresh()->locked_until);
    }

    public function test_lock_expires_after_fifteen_minutes(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; ++$i) {
            $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->travel(16)->minutes();

        $this->post(route('login.attempt'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
        $this->assertSame(0, $user->fresh()->failed_login_attempts);
    }

    public function test_unknown_email_gets_same_lockout_behaviour(): void
    {
        for ($i = 0; $i < 5; ++$i) {
            $this->post(route('login.attempt'), ['email' => 'nobody@example.com', 'password' => 'wrong']);
        }

        $this->post(route('login.attempt'), ['email' => 'nobody@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors(['email' => 'Too many failed login attempts. Please try again in 15 minutes.']);
        $this->assertSame(5, FailedLogin::where('email', 'nobody@example.com')->count());
    }

    public function test_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
