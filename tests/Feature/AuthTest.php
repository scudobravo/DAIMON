<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * AuthTest
 * 
 * Test feature per l'autenticazione.
 * 
 * Testa:
 * - Login con credenziali valide
 * - Login con credenziali non valide
 * - Generazione token dopo login
 * - Logout
 */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login con credenziali valide
     */
    public function test_login_with_valid_credentials(): void
    {
        // Crea un utente di test
        $user = User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        // Esegui login
        $response = $this->postJson('/api/login', [
            'username' => 'testuser',
            'password' => 'password123',
        ]);

        // Verifica risposta
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'token',
                'user' => [
                    'id',
                    'username',
                    'name',
                ],
            ])
            ->assertJson([
                'success' => true,
            ]);

        // Verifica che il token sia presente
        $this->assertNotEmpty($response->json('token'));
    }

    /**
     * Test login con credenziali non valide
     */
    public function test_login_with_invalid_credentials(): void
    {
        // Crea un utente di test
        User::factory()->create([
            'username' => 'testuser',
            'password' => Hash::make('password123'),
        ]);

        // Esegui login con password errata
        $response = $this->postJson('/api/login', [
            'username' => 'testuser',
            'password' => 'wrongpassword',
        ]);

        // Verifica risposta di errore
        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials',
            ]);
    }

    /**
     * Test login con validazione fallita
     */
    public function test_login_validation_fails(): void
    {
        // Esegui login senza username
        $response = $this->postJson('/api/login', [
            'password' => 'password123',
        ]);

        // Verifica risposta di validazione
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['username']);
    }

    /**
     * Test logout
     */
    public function test_logout(): void
    {
        // Crea un utente e autenticalo
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Esegui logout
        $response = $this->postJson('/api/logout', [], [
            'Authorization' => "Bearer {$token}",
        ]);

        // Verifica risposta
        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logout successful',
            ]);

        // Verifica che il token sia stato revocato
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'tokenable_type' => User::class,
        ]);
    }
}
