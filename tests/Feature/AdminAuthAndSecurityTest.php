<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_routes_and_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.settings.website'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_user_is_blocked_from_admin_login_and_dashboard(): void
    {
        $regularUser = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make('secret123'),
            'is_admin' => false,
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'user@example.com',
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($regularUser)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_login_access_dashboard_and_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@tokogenz.id',
            'password' => Hash::make('TokoGenZ#2026!'),
        ]);

        $loginResponse = $this->post(route('admin.login.submit'), [
            'email' => 'admin@tokogenz.id',
            'password' => 'TokoGenZ#2026!',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('Dashboard Overview');

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
