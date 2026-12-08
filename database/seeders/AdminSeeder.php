<?php

namespace Database\Seeders;

use App\Laravel\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use DB;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        DB::table('admin')->insert([
            'email' => env('ADMIN_EMAIL') ?: 'admin@gmail.com',
            'name' => 'Administrator',
            'password' => Hash::make(env('ADMIN_PASSWORD') ?: 'password'),
        ]);
    }
}
