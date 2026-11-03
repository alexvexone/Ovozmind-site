<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Auth\SessionGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthenticationDefaultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_guard_authenticates_users_with_the_eloquent_provider(): void
    {
        $user = User::factory()->create();
        $guard = Auth::guard();

        $this->assertInstanceOf(SessionGuard::class, $guard);
        $this->assertInstanceOf(EloquentUserProvider::class, $guard->getProvider());
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertFalse(Auth::attempt(['email' => $user->email, 'password' => 'incorrect']));
        $this->assertTrue(Auth::attempt(['email' => $user->email, 'password' => 'password']));
        $this->assertAuthenticatedAs($user);

        Auth::logout();

        $this->assertGuest();
    }

    public function test_default_password_broker_stores_and_validates_reset_tokens(): void
    {
        $user = User::factory()->create();
        $broker = Password::broker();
        $token = $broker->createToken($user);

        $this->assertTrue($broker->tokenExists($user, $token));
        $this->assertFalse($broker->tokenExists($user, 'incorrect'));

        $broker->deleteToken($user);

        $this->assertFalse($broker->tokenExists($user, $token));
    }

    public function test_sensitive_user_attributes_are_hidden(): void
    {
        $user = User::factory()->create();

        $this->assertArrayNotHasKey('password', $user->toArray());
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }
}
