<?php

namespace Database\Seeders;

use App\Laravel\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed five fixed users with known credentials.
     */
    public function run(): void
    {
        foreach (range(1, 5) as $i) {
            User::firstOrCreate(
                ['email' => "user{$i}@example.com"],
                ['name' => "User {$i}", 'password' => 'password']
            );
        }
    }
}
