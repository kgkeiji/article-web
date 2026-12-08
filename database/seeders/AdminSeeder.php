<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the administrator account, safe to run repeatedly.
     */
    public function run(): void
    {
        DB::table('admin')->updateOrInsert(
            ['email' => env('ADMIN_EMAIL') ?: 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD') ?: 'password'),
                'deleted_at' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
