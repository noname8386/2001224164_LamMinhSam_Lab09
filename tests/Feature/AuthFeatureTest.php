<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;

class AuthFeatureTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function user_can_login_successfully()
    {
        $user = User::factory()->create([
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');  // hoặc route bạn muốn chuyển đến
        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function guest_cannot_access_protected_route()
    {
        $response = $this->get('/articles/create');
        $response->assertRedirect('/login');
    }
}
