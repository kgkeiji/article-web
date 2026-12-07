<?php

namespace Database\Seeders;

use App\Laravel\Models\Page;
use App\Laravel\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        DB::table('admin')->insert([
            'email' => 'admin@gmail.com',
            'name' => 'Administrator',
            'password' => bcrypt('password'),
        ]);

        $home = ['Lorem Ipsum', 'Top Stories', 'Statistics', 'Latest', 'Newsletter'];
        foreach ($home as $position => $title) {
            Page::create([
                'title' => $title,
                'page_type' => 'home',
                'position' => $position,
            ]);
        }

        $about = ['About Us', 'Our Mission', 'Our Vission'];
        foreach ($about as $position => $title) {
            $position++;
            Page::create([
                'title' => $title,
                'content' => 'Modi animi et harum modi qui omnis aut sit. Neque delectus quod placeat doloribus ipsa temporibus delectus sunt. Assumenda ex omnis fuga dolorem.',
                'page_type' => 'about',
                'position' => $position,
            ]);
        }

        $contact = [
            ['title' => 'Contact Us',     'content' => 'Have a tip, a correction or a question? Write to us and we\'ll get back to you.'],
            ['title' => 'Email Address',  'content' => 'lorem@ipsum.com'],
            ['title' => 'Address',        'content' => '123 Lorem Street Ipsum City'],
        ];
        foreach ($contact as $index => $item) {
            Page::create([
                'title'     => $item['title'],
                'content'   => $item['content'],
                'page_type' => 'contact',
                'position'  => $index + 1,
            ]);
        }
    }
}
