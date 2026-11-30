<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_the_public_home_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Every space ready')
            ->assertSee('Login')
            ->assertSee('Register')
            ->assertSee('How it works');
    }

    public function test_signed_in_user_visiting_home_is_sent_to_dashboard(): void
    {
        $user = User::create([
            'name' => 'Campus Member',
            'email' => 'member@example.test',
            'password' => 'password-12345',
            'role' => 'campus_user',
        ]);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_logout_returns_the_user_to_the_public_home_page(): void
    {
        $user = User::create([
            'name' => 'Campus Member',
            'email' => 'logout@example.test',
            'password' => 'password-12345',
            'role' => 'campus_user',
        ]);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }
}
