<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\BreweryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * BreweryApiTest
 * 
 * Test feature per le API delle breweries.
 * 
 * Testa:
 * - Accesso alle API protette senza token (dovrebbe fallire)
 * - Recupero lista breweries con token valido
 * - Paginazione
 * - Mock delle chiamate HTTP verso OpenBreweryDB
 */
class BreweryApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test accesso API protetta senza token
     */
    public function test_protected_endpoint_requires_authentication(): void
    {
        $response = $this->getJson('/api/breweries');

        $response->assertStatus(401);
    }

    /**
     * Test recupero lista breweries con token valido
     */
    public function test_get_breweries_with_valid_token(): void
    {
        // Crea utente e token
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Mock della risposta HTTP da OpenBreweryDB
        Http::fake([
            'api.openbrewerydb.org/v1/breweries*' => Http::response([
                [
                    'id' => '1',
                    'name' => 'Test Brewery',
                    'brewery_type' => 'micro',
                    'city' => 'Test City',
                    'state' => 'Test State',
                    'country' => 'United States',
                ],
            ], 200),
        ]);

        // Chiama l'endpoint
        $response = $this->getJson('/api/breweries?page=1&per_page=20', [
            'Authorization' => "Bearer {$token}",
        ]);

        // Verifica risposta
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'brewery_type',
                        'city',
                        'state',
                        'country',
                    ],
                ],
                'pagination' => [
                    'page',
                    'per_page',
                ],
            ])
            ->assertJson([
                'success' => true,
            ]);
    }

    /**
     * Test paginazione
     */
    public function test_breweries_pagination(): void
    {
        // Crea utente e token
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Mock della risposta HTTP
        Http::fake([
            'api.openbrewerydb.org/v1/breweries*' => Http::response([
                ['id' => '1', 'name' => 'Brewery 1'],
                ['id' => '2', 'name' => 'Brewery 2'],
            ], 200),
        ]);

        // Chiama con parametri di paginazione
        $response = $this->getJson('/api/breweries?page=2&per_page=10', [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'pagination' => [
                    'page' => 2,
                    'per_page' => 10,
                ],
            ]);
    }

    /**
     * Test validazione parametri paginazione
     */
    public function test_breweries_pagination_validation(): void
    {
        // Crea utente e token
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Chiama con parametri non validi
        $response = $this->getJson('/api/breweries?page=-1&per_page=100', [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['page', 'per_page']);
    }

    /**
     * Test gestione errori API esterna
     */
    public function test_handles_external_api_error(): void
    {
        // Crea utente e token
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        // Mock di errore HTTP
        Http::fake([
            'api.openbrewerydb.org/v1/breweries*' => Http::response([], 500),
        ]);

        // Chiama l'endpoint
        $response = $this->getJson('/api/breweries', [
            'Authorization' => "Bearer {$token}",
        ]);

        // Verifica gestione errore
        $response->assertStatus(500)
            ->assertJson([
                'success' => false,
            ]);
    }
}
