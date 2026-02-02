<?php

namespace Tests\Unit;

use App\Services\BreweryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * BreweryServiceTest
 * 
 * Test unitari per BreweryService.
 * 
 * Testa:
 * - Chiamate HTTP verso OpenBreweryDB
 * - Gestione errori
 * - Timeout
 */
class BreweryServiceTest extends TestCase
{
    /**
     * Test recupero breweries
     */
    public function test_get_breweries(): void
    {
        // Mock della risposta HTTP
        Http::fake([
            'api.openbrewerydb.org/v1/breweries*' => Http::response([
                ['id' => '1', 'name' => 'Test Brewery'],
            ], 200),
        ]);

        $service = new BreweryService();
        $result = $service->getBreweries(1, 20);

        $this->assertIsArray($result);
        $this->assertNotEmpty($result);
    }

    /**
     * Test recupero brewery per ID
     */
    public function test_get_brewery_by_id(): void
    {
        // Mock della risposta HTTP
        Http::fake([
            'api.openbrewerydb.org/v1/breweries/1' => Http::response([
                'id' => '1',
                'name' => 'Test Brewery',
            ], 200),
        ]);

        $service = new BreweryService();
        $result = $service->getBreweryById('1');

        $this->assertIsArray($result);
        $this->assertEquals('1', $result['id']);
    }

    /**
     * Test brewery non trovata
     */
    public function test_get_brewery_by_id_not_found(): void
    {
        // Mock di 404
        Http::fake([
            'api.openbrewerydb.org/v1/breweries/999' => Http::response([], 404),
        ]);

        $service = new BreweryService();
        $result = $service->getBreweryById('999');

        $this->assertNull($result);
    }
}
