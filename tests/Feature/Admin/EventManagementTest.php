<?php

use App\Enums\EventType;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->create());
});

it('shows the event screens', function () {
    $event = Event::factory()->create();

    $this->get(route('admin.events.index'))->assertOk()->assertSee($event->title);
    $this->get(route('admin.events.create'))->assertOk();
    $this->get(route('admin.events.edit', $event))->assertOk();
});

it('creates an event, expanding LinkedIn slugs and dropping empty rows', function () {
    $this->post(route('admin.events.store'), [
        'title' => 'Tech&Meet Demo',
        'type' => 'tech-meet',
        'held_on' => '2026-10-15',
        'organizer_name' => 'Howest',
        'organizer_url' => 'https://www.howest.be',
        'people' => [
            ['name' => 'Jane Doe', 'linkedin_url' => 'jane-doe'],
            ['name' => 'John Roe', 'linkedin_url' => 'https://www.linkedin.com/in/john-roe/'],
            ['name' => 'No Link', 'linkedin_url' => ''],
            ['name' => '', 'linkedin_url' => ''],
        ],
        'links' => [
            ['label' => 'LinkedIn post', 'url' => 'https://www.linkedin.com/posts/demo'],
            ['label' => '', 'url' => ''],
        ],
        'is_published' => '1',
    ])->assertRedirect(route('admin.events.index'));

    $event = Event::query()->firstOrFail();

    expect($event->type)->toBe(EventType::TechMeet)
        ->and($event->held_on->toDateString())->toBe('2026-10-15')
        ->and($event->people)->toBe([
            ['name' => 'Jane Doe', 'linkedin_url' => 'https://www.linkedin.com/in/jane-doe/'],
            ['name' => 'John Roe', 'linkedin_url' => 'https://www.linkedin.com/in/john-roe/'],
            ['name' => 'No Link', 'linkedin_url' => null],
        ])
        ->and($event->links)->toBe([
            ['label' => 'LinkedIn post', 'url' => 'https://www.linkedin.com/posts/demo'],
        ]);
});

it('only accepts LinkedIn urls for tagged people', function () {
    $this->post(route('admin.events.store'), [
        'title' => 'Demo',
        'type' => 'event',
        'people' => [['name' => 'Eve', 'linkedin_url' => 'https://evil.example/in/eve']],
    ])->assertSessionHasErrors('people.0.linkedin_url');

    expect(Event::query()->count())->toBe(0);
});

it('rejects unsafe extra links', function () {
    $this->post(route('admin.events.store'), [
        'title' => 'Demo',
        'type' => 'event',
        'links' => [['label' => 'Bad', 'url' => 'javascript:alert(1)']],
    ])->assertSessionHasErrors('links.0.url');
});

it('rejects an unknown type', function () {
    $this->post(route('admin.events.store'), ['title' => 'Demo', 'type' => 'party'])
        ->assertSessionHasErrors('type');
});

it('updates and deletes an event', function () {
    $event = Event::factory()->create(['title' => 'Old']);

    $this->put(route('admin.events.update', $event), ['title' => 'New', 'type' => 'event', 'is_published' => '1'])
        ->assertRedirect(route('admin.events.index'));

    expect($event->refresh()->title)->toBe('New');

    $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));

    expect(Event::query()->count())->toBe(0);
});
