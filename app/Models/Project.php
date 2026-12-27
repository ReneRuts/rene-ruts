<?php

namespace App\Models;

use App\Enums\ProjectTheme;
use App\Models\Concerns\HasLocalizedDescription;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title',
    'slug',
    'description_nl',
    'description_en',
    'highlights_nl',
    'highlights_en',
    'year',
    'url',
    'repository_url',
    'image_path',
    'theme',
    'tags',
    'sort_order',
    'is_published',
])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasLocalizedDescription;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'theme' => ProjectTheme::class,
            'year' => 'integer',
            'tags' => 'array',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Project>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * The "what I did" items for the current locale, one per line in the admin.
     *
     * @return list<string>
     */
    public function localizedHighlights(): array
    {
        $isEnglish = app()->getLocale() === 'en';

        $raw = $isEnglish
            ? ($this->highlights_en ?: $this->highlights_nl)
            : ($this->highlights_nl ?: $this->highlights_en);

        return collect(preg_split('/\R/u', (string) $raw) ?: [])
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * The public URL of the uploaded image, if there is one.
     */
    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::disk('public')->url($this->image_path) : null;
    }
}
