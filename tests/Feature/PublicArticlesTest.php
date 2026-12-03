<?php

use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public articles show active records from every author and hide inactive records', function () {
    $firstAuthor = User::create(['name' => 'First Author']);
    $secondAuthor = User::create(['name' => 'Second Author']);

    $featuredArticle = Article::forceCreate([
        'user_id' => $firstAuthor->id,
        'name' => 'Published Featured Article',
        'description' => 'Featured content',
        'is_active' => true,
        'is_featured' => true,
    ]);
    Article::forceCreate([
        'user_id' => $secondAuthor->id,
        'name' => 'Published Recent Article',
        'description' => 'Recent content',
        'is_active' => true,
        'is_featured' => false,
    ]);
    $inactiveArticle = Article::forceCreate([
        'user_id' => $secondAuthor->id,
        'name' => 'Unpublished Article',
        'description' => 'Unpublished content',
        'is_active' => false,
        'is_featured' => true,
    ]);
    Article::forceCreate([
        'user_id' => $firstAuthor->id,
        'name' => 'Unpublished Recent Article',
        'description' => 'Unpublished recent content',
        'is_active' => false,
        'is_featured' => false,
    ]);

    $this->get(route('web.articles'))
        ->assertOk()
        ->assertSee('Published Featured Article')
        ->assertSee('Published Recent Article')
        ->assertDontSee('Unpublished Article')
        ->assertDontSee('Unpublished Recent Article')
        ->assertSee('data-article-filter="all"', false)
        ->assertSee('data-article-filter="featured"', false)
        ->assertSee('data-article-filter="recent"', false);

    $this->get(route('web.article', $featuredArticle->id))->assertOk();
    $this->get(route('web.article', $inactiveArticle->id))->assertNotFound();
});

test('public articles show an empty state when no article is published', function () {
    $this->get(route('web.articles'))
        ->assertOk()
        ->assertSee('No published articles yet.')
        ->assertDontSee('The Art of Building Creative Worlds');
});

test('public article filters and pagination retain the selected filter', function () {
    $author = User::create(['name' => 'Article Author']);

    foreach (range(1, 11) as $number) {
        Article::forceCreate([
            'user_id' => $author->id,
            'name' => "Featured Article {$number}",
            'description' => 'Featured content',
            'is_active' => true,
            'is_featured' => true,
        ]);
    }

    Article::forceCreate([
        'user_id' => $author->id,
        'name' => 'Recent Article',
        'description' => 'Recent content',
        'is_active' => true,
        'is_featured' => false,
    ]);

    $this->get(route('web.articles', ['filter' => 'featured']))
        ->assertOk()
        ->assertSee('Featured Article 11')
        ->assertDontSee('Recent Article')
        ->assertSee('filter=featured', false);

    $this->get(route('web.articles', ['filter' => 'featured', 'page' => 2]))
        ->assertOk()
        ->assertSee('Featured Article 1')
        ->assertDontSee('Recent Article');
});
