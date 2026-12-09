<?php

use App\Laravel\Controllers\Api\Backoffice\CMS\AboutController as ApiAboutController;
use App\Laravel\Controllers\Api\Backoffice\CMS\ContactController as ApiContactController;
use App\Laravel\Controllers\Api\Backoffice\CMS\HomeController as ApiHomeController;
use App\Laravel\Controllers\Backoffice\CMS\HomeController as BackofficeHomeController;
use App\Laravel\Models\CMS\About;
use App\Laravel\Models\CMS\Contact;
use App\Laravel\Models\CMS\Home;
use App\Laravel\Requests\PageRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public CMS API selects the newest active row by timestamp and id', function () {
    $createdAt = now()->subMinute();

    Home::create([
        'section' => 'card_1',
        'title' => 'Older version',
        'content' => 'Older content',
        'is_active' => true,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    Home::create([
        'section' => 'card_1',
        'title' => 'Newest version',
        'content' => 'Newest content',
        'is_active' => true,
        'created_at' => $createdAt,
        'updated_at' => $createdAt,
    ]);

    Home::create([
        'section' => 'card_1',
        'title' => 'Inactive version',
        'content' => 'Inactive content',
        'is_active' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->getJson('/api/cms/home')
        ->assertOk()
        ->assertJsonPath('data.card_1.title', 'Newest version');
});

test('backoffice edits the latest active row without changing older versions', function () {
    $older = Home::create([
        'section' => 'card_1',
        'title' => 'Older version',
        'content' => 'Keep this',
        'is_active' => true,
    ]);
    $selected = Home::create([
        'section' => 'card_1',
        'title' => 'Selected version',
        'content' => 'Before edit',
        'is_active' => true,
    ]);

    $request = PageRequest::create('/admin/cms/home', 'POST', [
        'title' => [
            'card_1' => 'Updated selected version',
            'card_2' => 'Card 2',
            'card_3' => 'Card 3',
            'card_4' => 'Card 4',
        ],
        'answer' => [
            'card_1' => 'Updated content',
            'card_2' => 'Content 2',
            'card_3' => 'Content 3',
            'card_4' => 'Content 4',
        ],
    ]);

    (new BackofficeHomeController)->store($request);

    expect($older->fresh()->title)->toBe('Older version')
        ->and($older->fresh()->content)->toBe('Keep this')
        ->and($selected->fresh()->title)->toBe('Updated selected version')
        ->and($selected->fresh()->content)->toBe('Updated content')
        ->and(Home::where('section', 'card_1')->count())->toBe(2);
});

test('API backoffice creates a new active version instead of updating an existing row', function () {
    $older = Home::create([
        'section' => 'card_1',
        'title' => 'Existing version',
        'content' => 'Existing content',
        'is_active' => true,
    ]);

    $request = PageRequest::create('/api/admin/cms/home/create', 'POST', [
        'section' => 'card_1',
        'title' => 'New card 1',
        'content' => 'New content 1',
    ]);

    $response = (new ApiHomeController)->store($request);

    expect($response->getStatusCode())->toBe(201)
        ->and($response->getData()->status_code)->toBe('HOME_PAGE_SECTION_CREATED')
        ->and($response->getData()->data->section)->toBe('card_1')
        ->and(Home::where('section', 'card_1')->count())->toBe(2)
        ->and($older->fresh()->title)->toBe('Existing version')
        ->and(Home::latestActiveForSection('card_1')->title)->toBe('New card 1');
});

test('API about and contact controllers validate their own sections', function (
    string $controllerClass,
    string $modelClass,
    string $section,
    ?string $title
) {
    $payload = [
        'section' => $section,
        'content' => 'CMS content',
    ];

    if ($title !== null) {
        $payload['title'] = $title;
    }

    $request = PageRequest::create('/api/admin/cms/create', 'POST', $payload);
    $response = (new $controllerClass)->store($request);

    expect($response->getStatusCode())->toBe(201)
        ->and($modelClass::where('section', $section)->first()->content)->toBe('CMS content');
})->with([
    'about' => [ApiAboutController::class, About::class, 'intro', null],
    'contact' => [ApiContactController::class, Contact::class, 'closing', null],
]);

test('API CMS stores return JSON field errors for invalid input', function (
    string $controllerClass,
    string $modelClass
) {
    $request = PageRequest::create('/api/admin/cms/create', 'POST', [
        'section' => 'not-a-valid-section',
    ]);

    $response = (new $controllerClass)->store($request);

    expect($response->getStatusCode())->toBe(422)
        ->and($response->headers->get('content-type'))->toContain('application/json')
        ->and($response->getData()->status_code)->toBe('INVALID_DATA')
        ->and($response->getData()->errors->section)->not->toBeEmpty()
        ->and($response->getData()->errors->content)->not->toBeEmpty()
        ->and($modelClass::count())->toBe(0);
})->with([
    'about' => [ApiAboutController::class, About::class],
    'contact' => [ApiContactController::class, Contact::class],
    'home' => [ApiHomeController::class, Home::class],
]);

test('API CMS stores report missing required titles', function (
    string $controllerClass,
    string $section
) {
    $request = PageRequest::create('/api/admin/cms/create', 'POST', [
        'section' => $section,
        'content' => 'Section content',
    ]);

    $response = (new $controllerClass)->store($request);

    expect($response->getStatusCode())->toBe(422)
        ->and($response->getData()->errors->title)->not->toBeEmpty();
})->with([
    'about heading' => [ApiAboutController::class, 'heading'],
    'home card' => [ApiHomeController::class, 'card_1'],
]);

test('API CMS updates return JSON field errors and do not save invalid input', function (
    string $controllerClass,
    string $modelClass,
    string $section
) {
    $record = $modelClass::create([
        'section' => $section,
        'title' => 'Existing title',
        'content' => 'Existing content',
        'is_active' => true,
    ]);
    $request = PageRequest::create('/api/admin/cms/edit/'.$record->id, 'POST', [
        'title' => 'Updated title',
    ]);

    $response = (new $controllerClass)->update($request, $record->id);

    expect($response->getStatusCode())->toBe(422)
        ->and($response->headers->get('content-type'))->toContain('application/json')
        ->and($response->getData()->status_code)->toBe('INVALID_DATA')
        ->and($response->getData()->errors->content)->not->toBeEmpty()
        ->and($record->fresh()->content)->toBe('Existing content');
})->with([
    'about' => [ApiAboutController::class, About::class, 'intro'],
    'contact' => [ApiContactController::class, Contact::class, 'closing'],
    'home' => [ApiHomeController::class, Home::class, 'card_1'],
]);

test('API CMS update edits the selected record and deleted records can be restored', function () {
    $older = Home::create([
        'section' => 'card_1',
        'title' => 'Older version',
        'content' => 'Older content',
        'is_active' => true,
    ]);
    $existing = Home::create([
        'section' => 'card_1',
        'title' => 'Existing version',
        'content' => 'Existing content',
        'is_active' => true,
    ]);

    $request = PageRequest::create('/api/admin/cms/home/edit/'.$existing->id, 'POST', [
        'title' => 'Updated version',
        'content' => 'Updated content',
    ]);
    $updatedResponse = (new ApiHomeController)->update($request, $existing->id);
    $updatedId = $updatedResponse->getData()->data->page_section_id;

    expect($updatedResponse->getStatusCode())->toBe(200)
        ->and($updatedResponse->getData()->status_code)->toBe('HOME_PAGE_SECTION_UPDATED')
        ->and($updatedId)->toBe($existing->id)
        ->and($existing->fresh()->title)->toBe('Updated version')
        ->and($existing->fresh()->content)->toBe('Updated content')
        ->and($older->fresh()->title)->toBe('Older version')
        ->and(Home::where('section', 'card_1')->count())->toBe(2)
        ->and(Home::latestActiveForSection('card_1')->title)->toBe('Updated version');

    $deleteRequest = PageRequest::create('/api/admin/cms/home/delete/'.$updatedId, 'POST');
    $deletedResponse = (new ApiHomeController)->destroy($deleteRequest, $updatedId);

    expect($deletedResponse->getStatusCode())->toBe(200)
        ->and($deletedResponse->getData()->status_code)->toBe('HOME_PAGE_SECTION_ARCHIVED')
        ->and(Home::find($updatedId))->toBeNull()
        ->and(Home::withTrashed()->find($updatedId)->trashed())->toBeTrue()
        ->and(Home::latestActiveForSection('card_1')->title)->toBe('Older version');

    $restoreRequest = PageRequest::create('/api/admin/cms/home/restore/'.$updatedId, 'POST');
    $restoredResponse = (new ApiHomeController)->restore($restoreRequest, $updatedId);

    expect($restoredResponse->getStatusCode())->toBe(200)
        ->and($restoredResponse->getData()->status_code)->toBe('HOME_PAGE_SECTION_RESTORED')
        ->and(Home::find($updatedId))->not->toBeNull();
});
