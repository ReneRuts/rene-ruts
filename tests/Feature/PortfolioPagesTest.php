<?php

use App\Models\Event;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

it('renders the public pages in both languages', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/projecten', '/en/projects', '/evenementen', '/en/events']);

it('lists published projects only', function () {
    Project::factory()->create(['title' => 'Visible project']);
    Project::factory()->draft()->create(['title' => 'Hidden project']);

    $this->get('/en/projects')
        ->assertOk()
        ->assertSee('Visible project')
        ->assertDontSee('Hidden project');
});

it('shows the description in the visitor language', function () {
    Project::factory()->create(['description_nl' => 'Nederlandse tekst', 'description_en' => 'English text']);

    $this->get('/projecten')->assertSee('Nederlandse tekst')->assertDontSee('English text');
    $this->get('/en/projects')->assertSee('English text')->assertDontSee('Nederlandse tekst');
});

it('links project cards to their detail page', function () {
    $project = Project::factory()->create(['title' => 'Linked project', 'slug' => 'linked-project']);

    $this->get('/projecten')->assertSee('/projecten/linked-project', false);
    $this->get('/en/projects')->assertSee('/en/projects/linked-project', false);
});

it('shows a project detail page in the visitor language', function () {
    Project::factory()->create([
        'title' => 'Detail project',
        'slug' => 'detail-project',
        'description_nl' => 'Nederlandse tekst',
        'description_en' => 'English text',
        'url' => 'https://example.com',
    ]);

    $this->get('/projecten/detail-project')
        ->assertOk()
        ->assertSee('Detail project')
        ->assertSee('Nederlandse tekst')
        ->assertSee('https://example.com', false);

    $this->get('/en/projects/detail-project')->assertOk()->assertSee('English text');
});

it('shows paragraphs, highlights, year and the next project on the detail page', function () {
    Project::factory()->create([
        'title' => 'First project',
        'slug' => 'first-project',
        'sort_order' => 1,
        'description_nl' => "Eerste alinea.\n\nTweede alinea.",
        'highlights_nl' => "Websiteontwerp op maat\nSnelle laadtijd\n",
        'year' => 2026,
    ]);
    Project::factory()->create(['title' => 'Second project', 'slug' => 'second-project', 'sort_order' => 2]);

    $this->get('/projecten/first-project')
        ->assertOk()
        ->assertSeeInOrder(['Eerste alinea.', 'Tweede alinea.'])
        ->assertSeeInOrder(['Websiteontwerp op maat', 'Snelle laadtijd'])
        ->assertSee('2026')
        ->assertSee('/projecten/second-project', false);

    // The last project links back to the first one.
    $this->get('/projecten/second-project')->assertSee('/projecten/first-project', false);
});

it('hides the next-project link when there is only one project', function () {
    Project::factory()->create(['slug' => 'only-one']);

    $this->get('/projecten/only-one')->assertOk()->assertDontSee('Volgend project');
});

it('returns 404 for drafts and unknown projects', function () {
    Project::factory()->draft()->create(['slug' => 'secret']);

    $this->get('/projecten/secret')->assertNotFound();
    $this->get('/projecten/does-not-exist')->assertNotFound();
});

it('lists published projects in the sitemap', function () {
    Project::factory()->create(['slug' => 'in-sitemap']);
    Project::factory()->draft()->create(['slug' => 'not-in-sitemap']);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertSee('/projecten/in-sitemap', false)
        ->assertDontSee('not-in-sitemap');
});

it('shows events with tagged people and links', function () {
    Event::factory()->techMeet()->create([
        'title' => 'Tech&Meet Demo',
        'people' => [
            ['name' => 'Jane Doe', 'linkedin_url' => 'https://www.linkedin.com/in/jane-doe/'],
            ['name' => 'No Link', 'linkedin_url' => null],
        ],
        'links' => [['label' => 'LinkedIn post', 'url' => 'https://www.linkedin.com/posts/demo']],
    ]);
    Event::factory()->draft()->create(['title' => 'Draft event']);

    $this->get('/en/events')
        ->assertOk()
        ->assertSee('Tech&amp;Meet Demo', false)
        ->assertSee('https://www.linkedin.com/in/jane-doe/', false)
        ->assertSee('No Link')
        ->assertSee('LinkedIn post')
        ->assertDontSee('Draft event');
});

it('orders events newest first', function () {
    Event::factory()->create(['title' => 'Older event', 'held_on' => '2025-01-01']);
    Event::factory()->create(['title' => 'Newer event', 'held_on' => '2026-06-01']);

    $this->get('/en/events')->assertSeeInOrder(['Newer event', 'Older event']);
});
