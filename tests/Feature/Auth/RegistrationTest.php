<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        $password = $this->strongPassword();

        return array_merge([
            'name' => 'Dr. Jane Doe',
            'email' => 'jane@clinic.test',
            'password' => $password,
            'password_confirmation' => $password,
            'role' => User::ROLE_DOCTOR,
        ], $overrides);
    }

    public function test_guests_cannot_register(): void
    {
        $this->get(route('register.form'))->assertRedirect(route('login'));
        $this->post(route('register'), $this->payload(['role' => User::ROLE_ADMIN]))->assertRedirect(route('login'));

        $this->assertDatabaseMissing('users', ['email' => 'jane@clinic.test']);
    }

    public function test_non_admin_staff_cannot_register_users(): void
    {
        $doctor = User::factory()->role(User::ROLE_DOCTOR)->create();

        $this->actingAs($doctor)->get(route('register.form'))->assertForbidden();
        $this->actingAs($doctor)->post(route('register'), $this->payload(['role' => User::ROLE_ADMIN]))->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'jane@clinic.test']);
    }

    public function test_admin_can_create_staff_user_with_role_and_verification_email(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('register'), $this->payload())
            ->assertRedirect(route('register.form'))
            ->assertSessionHas('status');

        $user = User::where('email', 'jane@clinic.test')->firstOrFail();
        $this->assertSame(User::ROLE_DOCTOR, $user->role);
        $this->assertNull($user->email_verified_at);
        $this->assertAuthenticatedAs($admin);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_password_complexity_and_role_are_validated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('register'), $this->payload(['password' => 'weakpass', 'password_confirmation' => 'weakpass', 'role' => 'superuser']))
            ->assertSessionHasErrors(['password', 'role']);
    }

    public function test_role_is_not_mass_assignable(): void
    {
        $user = User::create([
            'name' => 'X',
            'email' => 'x@clinic.test',
            'password' => $this->strongPassword(),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->assertSame(User::ROLE_RECEPTIONIST, $user->fresh()->role);
    }
}
