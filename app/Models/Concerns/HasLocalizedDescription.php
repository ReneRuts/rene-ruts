<?php

namespace App\Models\Concerns;

trait HasLocalizedDescription
{
    /**
     * The description in the current locale, falling back to the other language.
     */
    public function localizedDescription(): ?string
    {
        $isEnglish = app()->getLocale() === 'en';

        $primary = $isEnglish ? $this->description_en : $this->description_nl;
        $fallback = $isEnglish ? $this->description_nl : $this->description_en;

        return $primary ?: ($fallback ?: null);
    }

    /**
     * The localized description split into paragraphs (a blank line starts a new one).
     *
     * @return list<string>
     */
    public function localizedParagraphs(): array
    {
        return collect(preg_split('/\R{2,}/u', (string) $this->localizedDescription()) ?: [])
            ->map(fn (string $paragraph): string => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }
}
