<?php

namespace Database\Seeders;

use App\Laravel\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    private const ABOUT_CONTENT = 'Modi animi et harum modi qui omnis aut sit. Neque delectus quod placeat doloribus ipsa temporibus delectus sunt. Assumenda ex omnis fuga dolorem.';

    /**
     * Seed the default CMS pages.
     */
    public function run(): void
    {
        foreach (['Lorem Ipsum', 'Top Stories', 'Statistics', 'Latest', 'Newsletter'] as $position => $title) {
            Page::firstOrCreate(['page_type' => 'home', 'position' => $position], ['title' => $title]);
        }

        foreach ([1 => 'About Us', 2 => 'Our Mission', 3 => 'Our Vision'] as $position => $title) {
            Page::firstOrCreate(
                ['page_type' => 'about', 'position' => $position],
                ['title' => $title, 'content' => self::ABOUT_CONTENT]
            );
        }

        $contact = [
            1 => ['Contact Us', 'Have a tip, a correction or a question? Write to us and we\'ll get back to you.'],
            2 => ['Email Address', 'lorem@ipsum.com'],
            3 => ['Address', '123 Lorem Street Ipsum City'],
        ];

        foreach ($contact as $position => [$title, $content]) {
            Page::firstOrCreate(
                ['page_type' => 'contact', 'position' => $position],
                ['title' => $title, 'content' => $content]
            );
        }
    }
}
