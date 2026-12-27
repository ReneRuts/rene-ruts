<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\App;

class PortfolioController extends Controller
{
    public function projects(string $locale): View
    {
        App::setLocale($locale);

        return view('projects', [
            'projects' => Project::query()
                ->published()
                ->orderBy('sort_order')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function project(string $slug, string $locale): View
    {
        App::setLocale($locale);

        $projects = Project::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get()
            ->values();

        $project = $projects->firstWhere('slug', $slug);

        abort_if($project === null, 404);

        $position = $projects->search(fn (Project $candidate): bool => $candidate->is($project));
        $next = $projects->count() > 1 ? $projects[($position + 1) % $projects->count()] : null;

        return view('project', ['project' => $project, 'next' => $next]);
    }

    public function events(string $locale): View
    {
        App::setLocale($locale);

        return view('events', [
            'events' => Event::query()
                ->published()
                ->newestFirst()
                ->get(),
        ]);
    }
}
