<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'test@ibam.ma',
            'password' => bcrypt('password')
        ]);

        $response = $this->post('/login', [
            'email' => 'test@ibam.ma',
            'password' => 'password'
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/dashboard');
    }

    public function test_user_cannot_login_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'test@ibam.ma',
            'password' => bcrypt('password')
        ]);

        $response = $this->post('/login', [
            'email' => 'test@ibam.ma',
            'password' => 'wrong'
        ]);

        $this->assertGuest();
    }
}
