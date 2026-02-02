<?php

/**
 * Configurazione per OpenBreweryDB API
 * 
 * Questa configurazione centralizza i parametri per le chiamate HTTP
 * verso OpenBreweryDB, rendendo il codice più manutenibile e testabile.
 */
return [
    /*
    |--------------------------------------------------------------------------
    | Base URL
    |--------------------------------------------------------------------------
    |
    | URL base dell'API OpenBreweryDB. Può essere sovrascritto tramite
    | variabile d'ambiente OPEN_BREWERY_DB_BASE_URL.
    |
    */
    'base_url' => env('OPEN_BREWERY_DB_BASE_URL', 'https://api.openbrewerydb.org/v1'),

    /*
    |--------------------------------------------------------------------------
    | Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout in secondi per le richieste HTTP. Default 10 secondi.
    | Può essere sovrascritto tramite variabile d'ambiente OPEN_BREWERY_DB_TIMEOUT.
    |
    */
    'timeout' => env('OPEN_BREWERY_DB_TIMEOUT', 10),
];
