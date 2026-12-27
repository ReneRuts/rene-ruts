<?php

namespace Database\Seeders;

use App\Enums\ProjectTheme;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Seed the projects that were already on the landing page.
     */
    public function run(): void
    {
        Project::query()->updateOrCreate(
            ['title' => 'dvdjb9100.be'],
            [
                'description_nl' => 'De website voor Dag van de Jeugdbeweging Sint-Niklaas.',
                'description_en' => 'The website for Dag van de Jeugdbeweging Sint-Niklaas.',
                'slug' => 'dvdjb9100-be',
                'theme' => ProjectTheme::Ocean,
                'url' => 'https://dvdjb9100.be',
                'tags' => ['Website'],
                'sort_order' => 10,
                'is_published' => true,
            ],
        );

        Project::query()->updateOrCreate(
            ['title' => 'airmanballooning.be'],
            [
                'description_nl' => 'De website van Air-Man Ballooning.',
                'description_en' => 'The website of Air-Man Ballooning.',
                'slug' => 'airmanballooning-be',
                'theme' => ProjectTheme::Sky,
                'url' => 'https://airmanballooning.be',
                'tags' => ['Website'],
                'sort_order' => 20,
                'is_published' => true,
            ],
        );
    }
}
