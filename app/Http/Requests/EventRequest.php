<?php

namespace App\Http\Requests;

use App\Enums\EventType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    private const LINKEDIN_PATTERN = '#^https://([a-z0-9-]+\.)?linkedin\.com/#i';

    /**
     * Routes using this request are already behind the auth middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation: drop empty rows, expand LinkedIn slugs.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'people' => $this->cleanPeople(),
            'links' => $this->cleanLinks(),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::enum(EventType::class)],
            'held_on' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'organizer_name' => ['nullable', 'string', 'max:150'],
            'organizer_url' => ['nullable', 'url:http,https', 'max:255'],
            'description_nl' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'url' => ['nullable', 'url:http,https', 'max:255'],
            'people' => ['array', 'max:30'],
            'people.*.name' => ['required', 'string', 'max:100'],
            'people.*.linkedin_url' => ['nullable', 'url:https', 'max:255', 'regex:'.self::LINKEDIN_PATTERN],
            'links' => ['array', 'max:20'],
            'links.*.label' => ['required', 'string', 'max:80'],
            'links.*.url' => ['required', 'url:http,https', 'max:255'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'people.*.linkedin_url.regex' => 'Use a LinkedIn link, or just the profile name (e.g. jane-doe).',
            'people.*.linkedin_url.url' => 'Use a https:// LinkedIn link, or just the profile name (e.g. jane-doe).',
            'people.*.name.required' => 'Every tagged person needs a name.',
            'links.*.label.required' => 'Every extra link needs a label.',
            'links.*.url.required' => 'Every extra link needs a URL.',
            'links.*.url.url' => 'Extra links must be a valid http(s) URL.',
        ];
    }

    /**
     * The validated data, ready to be stored.
     *
     * @return array<string, mixed>
     */
    public function eventData(): array
    {
        $data = $this->validated();

        $data['people'] = array_values($data['people'] ?? []);
        $data['links'] = array_values($data['links'] ?? []);

        return $data;
    }

    /**
     * @return list<array{name: string, linkedin_url: ?string}>
     */
    private function cleanPeople(): array
    {
        return collect((array) $this->input('people', []))
            ->filter(fn (mixed $person): bool => is_array($person))
            ->map(fn (array $person): array => [
                'name' => trim((string) ($person['name'] ?? '')),
                'linkedin_url' => $this->normalizeLinkedin(trim((string) ($person['linkedin_url'] ?? ''))),
            ])
            ->reject(fn (array $person): bool => $person['name'] === '' && $person['linkedin_url'] === null)
            ->values()
            ->all();
    }

    /**
     * @return list<array{label: string, url: string}>
     */
    private function cleanLinks(): array
    {
        return collect((array) $this->input('links', []))
            ->filter(fn (mixed $link): bool => is_array($link))
            ->map(fn (array $link): array => [
                'label' => trim((string) ($link['label'] ?? '')),
                'url' => trim((string) ($link['url'] ?? '')),
            ])
            ->reject(fn (array $link): bool => $link['label'] === '' && $link['url'] === '')
            ->values()
            ->all();
    }

    /**
     * Accepts a full URL or just the profile slug ("jane-doe").
     */
    private function normalizeLinkedin(string $value): ?string
    {
        if ($value === '') {
            return null;
        }

        if (preg_match('/^[\p{L}\p{N}%_-]+$/u', $value) === 1) {
            $slug = str_contains($value, '%') ? $value : rawurlencode($value);

            return 'https://www.linkedin.com/in/'.$slug.'/';
        }

        return $value;
    }
}
