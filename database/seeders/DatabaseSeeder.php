<?php

namespace Database\Seeders;

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            UserSeeder::class,
            PageSeeder::class,
        ]);

        for ($i = 1; $i <= 15; $i++) {

            $user = User::create([
                'name'  => fake()->name(),
                'email' => 'user' . $i . '@gmail.com',
                'password' => bcrypt('password'),
            ]);

            for ($j = 1; $j <= 10; $j++) {
                $createdAt = fake()->dateTimeBetween('-60 days', 'now');

                Article::create([
                    'user_id'    => $user->id,
                    'name'      => rtrim(fake()->sentence(rand(6, 12)), '.'),
                    'description'    => collect(fake()->paragraphs(rand(3, 5)))
                        ->map(fn($p) => '<p>' . $p . '</p>')
                        ->implode("\n"),
                    'view'       => fake()->numberBetween(100, 1000),
                    // 'featured_until' => rand(0, 1) ? now()->addDays(rand(1, 60)) : null,
                    // 'is_featured' => rand(0, 1),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }
        }
    }
}
