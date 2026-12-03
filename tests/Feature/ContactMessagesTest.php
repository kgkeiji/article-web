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

    $this->post(route('web.contact.store'), $message)
        ->assertRedirect(route('web.contact'))
        ->assertSessionHas('notification-msg', 'Your message has been sent.');

    $this->assertDatabaseHas('contact_messages', $message);
});

test('contact form validates required and valid email fields', function () {
    $this->from(route('web.contact'))
        ->post(route('web.contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ])
        ->assertRedirect(route('web.contact'))
        ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

    expect(ContactMessage::count())->toBe(0);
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
