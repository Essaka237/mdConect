<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Compte Super Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@mdconnect.cm'],
            [
                'name' => 'Admin MD CONNECT',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles(['super-admin']);

        // 2. Compte Agent
        $agent = User::firstOrCreate(
            ['email' => 'agent@mdconnect.cm'],
            [
                'name' => 'Agent Dossier',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $agent->syncRoles(['agent']);

        // 3. Compte Client (le booted() met 'client', syncRoles garantit le rôle exact)
        $client = User::firstOrCreate(
            ['email' => 'client@mdconnect.cm'],
            [
                'name' => 'Client Test',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $client->syncRoles(['client']);
    }
}
