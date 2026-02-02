<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * @param string $username
     * @param string $password
     * @return User|null L'utente autenticato o null se le credenziali sono errate
     */
    public function authenticate(string $username, string $password): ?User
    {
        $user = User::where('username', $username)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    /**
     * @param User $user
     * @param string $tokenName Nome del token (default: 'api-token')
     * @return string Il token generato
     */
    public function createToken(User $user, string $tokenName = 'api-token'): string
    {
        return $user->createToken($tokenName)->plainTextToken;
    }
}
