<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_persists_a_hashed_password_and_signs_in_the_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Avery Traveler',
            'email' => 'avery@example.com',
            'password' => 'wanderlust123',
            'password_confirmation' => 'wanderlust123',
        ]);

        $user = User::where('email', 'avery@example.com')->firstOrFail();

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('wanderlust123', $user->password));
        $this->assertDatabaseHas('users', [
            'name' => 'Avery Traveler',
            'email' => 'avery@example.com',
        ]);
    }

    public function test_existing_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'traveler@example.com',
            'password' => 'correct-password',
        ]);

        $this->post('/login', [
            'email' => 'traveler@example.com',
            'password' => 'correct-password',
            'remember' => '1',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_registration_requires_a_unique_email_and_confirmed_password(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->from('/register')->post('/register', [
            'name' => 'Another Traveler',
            'email' => 'taken@example.com',
            'password' => 'wanderlust123',
            'password_confirmation' => 'different-password',
        ])->assertRedirect('/register')
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_invalid_login_is_rejected(): void
    {
        User::factory()->create([
            'email' => 'traveler@example.com',
            'password' => 'correct-password',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'traveler@example.com',
            'password' => 'not-the-password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
