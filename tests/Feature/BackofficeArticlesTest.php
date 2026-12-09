<?php

use App\Laravel\Models\Admin;
use App\Laravel\Models\Article;
use App\Laravel\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('backoffice article list links to details and inactive articles can be viewed', function () {
    $author = User::create(['name' => 'Article Author']);
    $article = Article::forceCreate([
        'user_id' => $author->id,
        'name' => 'Backoffice Article',
        'description' => '<p>Article body</p>',
        'is_active' => false,
        'is_featured' => true,
    ]);
    $admin = Admin::forceCreate([
        'name' => 'Site Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('backoffice.cms.articles'))
        ->assertOk()
        ->assertSee(route('backoffice.cms.articles.show', $article->id), false);

    $this->get(route('backoffice.cms.articles.show', $article->id))
        ->assertOk()
        ->assertSee($article->name)
        ->assertSee('Article body')
        ->assertSee('Active')
        ->assertSee('Featured')
        ->assertSee($author->name);

    $this->post(route('backoffice.cms.articles.toggle', $article->id), [
        'field' => 'is_active',
        'value' => 1,
        'return_to' => 'show',
    ])->assertRedirect(route('backoffice.cms.articles.show', $article->id));

    $this->post(route('backoffice.cms.articles.toggle', $article->id), [
        'field' => 'is_featured',
        'value' => 0,
        'return_to' => 'show',
    ])->assertRedirect(route('backoffice.cms.articles.show', $article->id));

    $this->assertDatabaseHas('articles', [
        'id' => $article->id,
        'is_active' => true,
        'is_featured' => false,
    ]);
});

test('backoffice article details require authentication and return not found for missing articles', function () {
    $this->get(route('backoffice.cms.articles.show', 999))
        ->assertRedirect(route('backoffice.auth.login'));

    $admin = Admin::forceCreate([
        'name' => 'Site Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('backoffice.cms.articles.show', 999))
        ->assertNotFound();
});

test('backoffice article list filters by status and featured state', function () {
    $author = User::create(['name' => 'Article Author']);
    $activeFeatured = Article::forceCreate([
        'user_id' => $author->id,
        'name' => 'Active Featured Article',
        'description' => 'Active featured content',
        'is_active' => true,
        'is_featured' => true,
    ]);
    $inactiveFeatured = Article::forceCreate([
        'user_id' => $author->id,
        'name' => 'Inactive Featured Article',
        'description' => 'Inactive featured content',
        'is_active' => false,
        'is_featured' => true,
    ]);
    Article::forceCreate([
        'user_id' => $author->id,
        'name' => 'Active Regular Article',
        'description' => 'Active regular content',
        'is_active' => true,
        'is_featured' => false,
    ]);
    $admin = Admin::forceCreate([
        'name' => 'Site Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('backoffice.cms.articles', ['filter' => 'active']))
        ->assertOk()
        ->assertSee($activeFeatured->name)
        ->assertSee('Active Regular Article')
        ->assertDontSee($inactiveFeatured->name);

    $this->get(route('backoffice.cms.articles', ['filter' => 'inactive']))
        ->assertOk()
        ->assertSee($inactiveFeatured->name)
        ->assertDontSee($activeFeatured->name)
        ->assertDontSee('Active Regular Article');

    $this->get(route('backoffice.cms.articles', ['filter' => 'featured']))
        ->assertOk()
        ->assertSee($activeFeatured->name)
        ->assertSee($inactiveFeatured->name)
        ->assertDontSee('Active Regular Article');
});
