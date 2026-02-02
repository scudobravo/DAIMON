<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder
 * 
 * Seeder per popolare il database con dati iniziali.
 * Crea l'utente root con le credenziali specificate nei requisiti.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crea l'utente root se non esiste già
        User::firstOrCreate(
            ['username' => 'root'],
            [
                'name' => 'Root User',
                'email' => 'root@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
