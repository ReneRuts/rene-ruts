<?php

namespace App\Models;

use App\Enums\EventType;
use App\Models\Concerns\HasLocalizedDescription;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'type',
    'held_on',
    'location',
    'organizer_name',
    'organizer_url',
    'description_nl',
    'description_en',
    'url',
    'people',
    'links',
    'is_published',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory, HasLocalizedDescription;

    /**
     * Get the attributes that should be cast.
     *
     * `people` is a list of `['name' => string, 'linkedin_url' => ?string]`,
     * `links` is a list of `['label' => string, 'url' => string]`.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => EventType::class,
            'held_on' => 'date',
            'people' => 'array',
            'links' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Event>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Newest first; events without a date go last.
     *
     * @param  Builder<Event>  $query
     */
    public function scopeNewestFirst(Builder $query): void
    {
        $query->orderByRaw('held_on IS NULL')->orderByDesc('held_on')->orderByDesc('id');
    }
}
