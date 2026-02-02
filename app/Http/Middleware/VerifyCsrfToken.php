<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * Le route API non richiedono CSRF token perché utilizzano
     * autenticazione token-based (Bearer token) tramite Sanctum.
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/*',
    ];
}
