<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Buyer',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'buyer',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_new_sellers_can_register_and_redirect_to_seller_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Seller',
            'email' => 'newseller@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'seller',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('seller.dashboard'));
    }

    public function test_users_cannot_self_register_as_admin(): void
    {
        $response = $this->post('/register', [
            'name' => 'Fake Admin',
            'email' => 'fakeadmin@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'role' => 'admin',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
    }
}
