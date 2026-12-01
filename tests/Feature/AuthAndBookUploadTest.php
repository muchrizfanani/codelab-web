<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AuthAndBookUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_and_access_profile_with_jwt(): void
    {
        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Codelab User',
            'email' => 'codelab@example.com',
            'password' => 'password123',
        ]);

        $registerResponse
            ->assertCreated()
            ->assertJsonPath('user.email', 'codelab@example.com');

        $this->assertNotEquals(
            'password123',
            User::where('email', 'codelab@example.com')->firstOrFail()->password
        );

        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'codelab@example.com',
            'password' => 'password123',
        ]);

        $loginResponse
            ->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'user']);

        $token = $loginResponse->json('token');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'codelab@example.com');

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/auth/logout')
            ->assertOk();
    }

    public function test_protected_routes_reject_requests_without_token(): void
    {
        $this->getJson('/api/auth/me')
            ->assertUnauthorized();

        $this->postJson('/api/books', [])
            ->assertUnauthorized();
    }

    public function test_public_books_route_does_not_require_token(): void
    {
        $this->getJson('/api/books')
            ->assertOk();
    }

    public function test_authenticated_user_can_upload_a_book_cover(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])
            ->post('/api/books', [
                'title' => 'Test Book',
                'author' => 'Test Author',
                'file_path' => UploadedFile::fake()->image('cover.jpg', 200, 200),
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.title', 'Test Book')
            ->assertJsonStructure(['data' => ['file_path', 'file_url']]);

        Storage::disk('public')->assertExists(
            $response->json('data.file_path')
        );
    }

    public function test_book_cover_rejects_invalid_file_type(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $this->withHeaders([
            'Authorization' => 'Bearer '.$token,
            'Accept' => 'application/json',
        ])
            ->post('/api/books', [
                'title' => 'Test Book',
                'author' => 'Test Author',
                'file_path' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
            ])
            ->assertUnprocessable();
    }
}
