<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BreweryService
{
    /**
     * Base URL dell'API OpenBreweryDB
     * 
     * @var string
     */
    private string $baseUrl;

    /**
     * Timeout per le richieste HTTP in secondi
     * 
     * @var int
     */
    private int $timeout;

    /**
     * @param string|null $baseUrl URL base (default da config)
     * @param int|null $timeout Timeout in secondi (default da config)
     */
    public function __construct(?string $baseUrl = null, ?int $timeout = null)
    {
        $this->baseUrl = $baseUrl ?? config('openbrewerydb.base_url');
        $this->timeout = $timeout ?? config('openbrewerydb.timeout');
    }

    /**
     * Recupera una lista paginata di breweries
     * 
     * @param int $page Numero di pagina (default: 1)
     * @param int $perPage Numero di risultati per pagina (default: 20)
     * @return array Risposta dell'API con i dati delle breweries
     * @throws \Exception Se la richiesta HTTP fallisce
     */
    public function getBreweries(int $page = 1, int $perPage = 20): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->baseUrl}/breweries", [
                    'page' => $page,
                    'per_page' => $perPage,
                ]);

            if ($response->failed()) {
                Log::error('OpenBreweryDB API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new \Exception('Failed to fetch breweries from OpenBreweryDB');
            }

            return $response->json() ?? [];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('OpenBreweryDB API connection error', [
                'message' => $e->getMessage(),
            ]);

            throw new \Exception('Connection error while fetching breweries');
        }
    }

    /**
     * Recupera una singola brewery per ID
     * 
     * @param string $id ID della brewery
     * @return array|null Dati della brewery o null se non trovata
     * @throws \Exception Se la richiesta HTTP fallisce
     */
    public function getBreweryById(string $id): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->get("{$this->baseUrl}/breweries/{$id}");

            if ($response->failed()) {
                if ($response->status() === 404) {
                    return null;
                }

                Log::error('OpenBreweryDB API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                throw new \Exception('Failed to fetch brewery from OpenBreweryDB');
            }

            return $response->json();
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('OpenBreweryDB API connection error', [
                'message' => $e->getMessage(),
            ]);

            throw new \Exception('Connection error while fetching brewery');
        }
    }
}
