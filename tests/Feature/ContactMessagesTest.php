<?php

use App\Laravel\Models\Admin;
use App\Laravel\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('contact form stores messages and redirects with a confirmation', function () {
    $message = [
        'name' => 'Jane Reader',
        'email' => 'jane@example.com',
        'subject' => 'Article feedback',
        'message' => 'I enjoyed the latest article.',
    ];

    $this->get(route('web.contact'))->assertOk();

    $this->post(route('web.contact'), $message)
        ->assertRedirect(route('web.contact'))
        ->assertSessionHas('notification-msg', 'Message successfully submitted.');

    $this->assertDatabaseHas('contact_messages', $message);
});

test('contact form validates required and valid email fields', function () {
    $this->from(route('web.contact'))
        ->post(route('web.contact'), [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ])
        ->assertRedirect(route('web.contact'))
        ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    expect(ContactMessage::count())->toBe(0);
});

test('contact form rejects messages that are too short', function () {
    $this->from(route('web.contact'))
        ->post(route('web.contact'), [
            'name' => 'Jane Reader',
            'email' => 'jane@example.com',
            'subject' => 'Hi',
            'message' => 'Too short',
        ])
        ->assertRedirect(route('web.contact'))
        ->assertSessionHasErrors(['subject', 'message']);

    expect(ContactMessage::count())->toBe(0);
});

test('contact form rejects names with invalid characters', function () {
    $this->from(route('web.contact'))
        ->post(route('web.contact'), [
            'name' => 'Jane 123',
            'email' => 'jane@example.com',
            'subject' => 'Article feedback',
            'message' => 'I enjoyed the latest article.',
        ])
        ->assertRedirect(route('web.contact'))
        ->assertSessionHasErrors('name');

    expect(ContactMessage::count())->toBe(0);
});

test('contact form accepts accented and hyphenated names', function () {
    $message = [
        'name' => "José Anne-Marie O'Neil",
        'email' => 'jose@example.com',
        'subject' => 'Article feedback',
        'message' => 'I enjoyed the latest article.',
    ];

    $this->from(route('web.contact'))
        ->post(route('web.contact'), $message)
        ->assertRedirect(route('web.contact'))
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('contact_messages', $message);
});

test('contact form rejects messages over the maximum length', function () {
    $this->from(route('web.contact'))
        ->post(route('web.contact'), [
            'name' => 'Jane Reader',
            'email' => 'jane@example.com',
            'subject' => 'Article feedback',
            'message' => str_repeat('a', 5001),
        ])
        ->assertRedirect(route('web.contact'))
        ->assertSessionHasErrors('message');

    expect(ContactMessage::count())->toBe(0);
});

test('contact form stores long messages', function () {
    $body = str_repeat('Lorem ipsum dolor sit amet. ', 100);

    $this->from(route('web.contact'))
        ->post(route('web.contact'), [
            'name' => 'Jane Reader',
            'email' => 'jane@example.com',
            'subject' => 'Article feedback',
            'message' => $body,
        ])
        ->assertRedirect(route('web.contact'))
        ->assertSessionHasNoErrors();

    expect(ContactMessage::first()->message)->toHaveLength(strlen(rtrim($body)));
});

test('contact form shows validation errors on the page', function () {
    $response = $this->followingRedirects()
        ->from(route('web.contact'))
        ->post(route('web.contact'), [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ])
        ->assertOk()
        ->assertSee('Some fields are missing or not accepted.')
        ->assertSee('Name is required.')
        ->assertSee('Please provide a valid email address.')
        ->assertSee('Subject is required.')
        ->assertSee('Message is required.');

    $html = $response->getContent();

    foreach (['name', 'email', 'subject', 'message'] as $field) {
        preg_match('/<(?:input|textarea)[^>]*id="'.$field.'"[^>]*>/', $html, $match);
        expect($match[0] ?? '')->toContain('is-invalid');
    }
});

test('backoffice contact message inbox is protected and displays messages', function () {
    $this->get(route('backoffice.cms.messages'))
        ->assertRedirect(route('backoffice.auth.login'));

    $message = ContactMessage::create([
        'name' => 'Jane Reader',
        'email' => 'jane@example.com',
        'subject' => 'Article feedback',
        'message' => 'Please publish more stories.',
    ]);

    $admin = Admin::forceCreate([
        'name' => 'Site Admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
    ]);

    $this->actingAs($admin, 'admin')
        ->get(route('backoffice.cms.messages'))
        ->assertOk()
        ->assertSee($message->name)
        ->assertSee($message->email)
        ->assertSee($message->subject)
        ->assertSee($message->message);
});
