<?php

namespace App\Http\Requests;

use App\Enums\ProjectTheme;
use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    /**
     * Routes using this request are already behind the auth middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $slug = Str::lower(trim((string) $this->input('slug', '')));

        $this->merge([
            'slug' => $slug === '' ? null : $slug,
            'is_published' => $this->boolean('is_published'),
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'slug' => [
                'nullable',
                'alpha_dash:ascii',
                'max:120',
                Rule::unique('projects', 'slug')->ignore($this->route('project')),
            ],
            'description_nl' => ['nullable', 'string', 'max:3000'],
            'description_en' => ['nullable', 'string', 'max:3000'],
            'highlights_nl' => ['nullable', 'string', 'max:2000'],
            'highlights_en' => ['nullable', 'string', 'max:2000'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
            'repository_url' => ['nullable', 'url:http,https', 'max:255'],
            'theme' => ['nullable', Rule::enum(ProjectTheme::class)],
            // SVG is deliberately not allowed: it can carry scripts.
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['boolean'],
            'tags' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * The validated data, ready to be stored (the image upload is handled by the controller).
     *
     * @return array<string, mixed>
     */
    public function projectData(): array
    {
        $data = $this->validated();

        unset($data['image'], $data['remove_image']);

        $data['slug'] ??= $this->uniqueSlug($data['title']);
        $data['theme'] ??= ProjectTheme::Ocean->value;
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['tags'] = collect(explode(',', (string) ($data['tags'] ?? '')))
            ->map(fn (string $tag): string => Str::limit(trim($tag), 30, ''))
            ->filter()
            ->unique()
            ->take(10)
            ->values()
            ->all();

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $current = $this->route('project');
        $base = Str::slug(str_replace('.', '-', $title)) ?: 'project';
        $slug = $base;
        $suffix = 2;

        while (
            Project::query()
                ->where('slug', $slug)
                ->when($current instanceof Project, fn ($query) => $query->whereKeyNot($current->getKey()))
                ->exists()
        ) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
