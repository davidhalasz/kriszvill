<?php

namespace Tests\Feature;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_the_dashboard(): void
    {
        $this->get(RouteServiceProvider::HOME)
            ->assertRedirect('/login');
    }

    public function test_authenticated_users_can_render_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(RouteServiceProvider::HOME)
            ->assertOk()
            ->assertViewIs('dashboard');
    }

    public function test_authenticated_users_can_render_the_profile_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/user/profile')
            ->assertOk()
            ->assertViewIs('profile.show');
    }
}
