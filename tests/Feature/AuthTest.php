<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

final class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string, string}> */
    public static function protectedRoutes(): array
    {
        return [
            'dashboard' => ['GET', '/dashboard'],
            'list' => ['GET', '/products'],
            'create form' => ['GET', '/products/create'],
            'store' => ['POST', '/products'],
            'show' => ['GET', '/products/1'],
            'edit form' => ['GET', '/products/1/edit'],
            'update' => ['PUT', '/products/1'],
            'delete' => ['DELETE', '/products/1'],
            'category list' => ['GET', '/categories'],
            'category create form' => ['GET', '/categories/create'],
            'category store' => ['POST', '/categories'],
            'category edit form' => ['GET', '/categories/1/edit'],
            'category update' => ['PUT', '/categories/1'],
            'category delete' => ['DELETE', '/categories/1'],
        ];
    }

    #[DataProvider('protectedRoutes')]
    public function test_guests_are_redirected_to_login(string $method, string $uri): void
    {
        $this->call($method, $uri)->assertRedirect('/login');
    }

    public function test_user_can_log_in_and_returns_to_the_intended_page(): void
    {
        $user = User::factory()->create();
        $this->get('/products');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/products');

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_and_unknown_email_get_the_same_message(): void
    {
        $user = User::factory()->create();

        foreach ([$user->email, 'nobody@example.com'] as $email) {
            $this->from('/login')
                ->post('/login', ['email' => $email, 'password' => 'wrong'])
                ->assertRedirect('/login')
                ->assertSessionHasErrors(['email' => 'The provided credentials do not match our records.']);
        }

        $this->assertGuest();
    }

    public function test_failed_login_keeps_the_email_but_not_the_password(): void
    {
        $this->from('/login')
            ->followingRedirects()
            ->post('/login', ['email' => 'nobody@example.com', 'password' => 'secret-input'])
            ->assertSee('value="nobody@example.com"', false)
            ->assertDontSee('secret-input');
    }

    public function test_login_is_throttled_after_ten_attempts(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 10; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
