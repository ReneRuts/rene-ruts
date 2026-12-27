<?php

use App\Enums\ProjectTheme;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
});

it('shows the project screens', function () {
    $project = Project::factory()->create();

    $this->get(route('admin.projects.index'))->assertOk()->assertSee($project->title);
    $this->get(route('admin.projects.create'))->assertOk();
    $this->get(route('admin.projects.edit', $project))->assertOk();
});

it('creates a project with a generated slug and turns the tags into a list', function () {
    $this->post(route('admin.projects.store'), [
        'title' => 'My site',
        'description_nl' => 'Beschrijving',
        'url' => 'https://example.com',
        'tags' => 'Laravel, Tailwind CSS, , Laravel',
        'sort_order' => '5',
        'is_published' => '1',
    ])->assertRedirect(route('admin.projects.index'));

    $project = Project::query()->firstOrFail();

    expect($project->title)->toBe('My site')
        ->and($project->slug)->toBe('my-site')
        ->and($project->theme)->toBe(ProjectTheme::Ocean)
        ->and($project->tags)->toBe(['Laravel', 'Tailwind CSS'])
        ->and($project->sort_order)->toBe(5)
        ->and($project->is_published)->toBeTrue();
});

it('stores highlights and the year', function () {
    $this->post(route('admin.projects.store'), [
        'title' => 'With extras',
        'highlights_nl' => "Een\nTwee",
        'year' => '2026',
    ])->assertRedirect(route('admin.projects.index'));

    $project = Project::query()->firstOrFail();

    expect($project->localizedHighlights())->toBe(['Een', 'Twee'])
        ->and($project->year)->toBe(2026);
});

it('rejects an impossible year', function () {
    $this->post(route('admin.projects.store'), ['title' => 'Bad year', 'year' => '1800'])
        ->assertSessionHasErrors('year');
});

it('keeps generated slugs unique', function () {
    Project::factory()->create(['slug' => 'my-site']);

    $this->post(route('admin.projects.store'), ['title' => 'My site'])
        ->assertRedirect(route('admin.projects.index'));

    expect(Project::query()->orderByDesc('id')->first()->slug)->toBe('my-site-2');
});

it('rejects a slug that is already taken', function () {
    Project::factory()->create(['slug' => 'taken']);

    $this->post(route('admin.projects.store'), ['title' => 'Other', 'slug' => 'taken'])
        ->assertSessionHasErrors('slug');
});

it('rejects non-http urls', function () {
    $this->post(route('admin.projects.store'), [
        'title' => 'Bad',
        'url' => 'javascript:alert(1)',
    ])->assertSessionHasErrors('url');

    expect(Project::query()->count())->toBe(0);
});

it('requires a title', function () {
    $this->post(route('admin.projects.store'), [])->assertSessionHasErrors('title');
});

it('stores an uploaded image', function () {
    $this->post(route('admin.projects.store'), [
        'title' => 'With image',
        'theme' => 'forest',
        'image' => UploadedFile::fake()->image('shot.png', 1200, 800),
    ])->assertRedirect(route('admin.projects.index'));

    $project = Project::query()->firstOrFail();

    expect($project->theme)->toBe(ProjectTheme::Forest)
        ->and($project->imageUrl())->not->toBeNull();

    Storage::disk('public')->assertExists($project->image_path);
});

it('rejects svg and non-image uploads', function (UploadedFile $file) {
    $this->post(route('admin.projects.store'), ['title' => 'Bad image', 'image' => $file])
        ->assertSessionHasErrors('image');

    expect(Project::query()->count())->toBe(0);
})->with([
    'svg' => fn () => UploadedFile::fake()->create('x.svg', 10, 'image/svg+xml'),
    'php' => fn () => UploadedFile::fake()->create('x.php', 10, 'application/x-php'),
]);

it('replaces and removes the image on update', function () {
    $project = Project::factory()->create();

    $this->put(route('admin.projects.update', $project), [
        'title' => 'Updated',
        'is_published' => '1',
        'image' => UploadedFile::fake()->image('one.png'),
    ]);

    $first = $project->refresh()->image_path;
    Storage::disk('public')->assertExists($first);

    $this->put(route('admin.projects.update', $project), [
        'title' => 'Updated',
        'is_published' => '1',
        'image' => UploadedFile::fake()->image('two.png'),
    ]);

    $second = $project->refresh()->image_path;
    Storage::disk('public')->assertMissing($first);
    Storage::disk('public')->assertExists($second);

    $this->put(route('admin.projects.update', $project), [
        'title' => 'Updated',
        'is_published' => '1',
        'remove_image' => '1',
    ]);

    expect($project->refresh()->image_path)->toBeNull();
    Storage::disk('public')->assertMissing($second);
});

it('updates a project and can unpublish it', function () {
    $project = Project::factory()->create(['title' => 'Old', 'slug' => 'old']);

    $this->put(route('admin.projects.update', $project), ['title' => 'New', 'slug' => 'old'])
        ->assertRedirect(route('admin.projects.index'));

    $project->refresh();

    expect($project->title)->toBe('New')->and($project->is_published)->toBeFalse();
});

it('deletes a project and its image', function () {
    $project = Project::factory()->create(['image_path' => 'projects/demo.png']);
    Storage::disk('public')->put('projects/demo.png', 'x');

    $this->delete(route('admin.projects.destroy', $project))->assertRedirect(route('admin.projects.index'));

    expect(Project::query()->count())->toBe(0);
    Storage::disk('public')->assertMissing('projects/demo.png');
});
