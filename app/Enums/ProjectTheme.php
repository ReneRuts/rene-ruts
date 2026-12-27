<?php

namespace App\Enums;

enum ProjectTheme: string
{
    case Ocean = 'ocean';
    case Sky = 'sky';
    case Forest = 'forest';
    case Sunset = 'sunset';
    case Violet = 'violet';
    case Slate = 'slate';

    /**
     * The CSS gradient shown behind the project image.
     */
    public function gradient(): string
    {
        return match ($this) {
            self::Ocean => 'linear-gradient(135deg, #2563eb, #38bdf8)',
            self::Sky => 'linear-gradient(135deg, #bfdbfe, #e0f2fe)',
            self::Forest => 'linear-gradient(135deg, #064e3b, #34d399)',
            self::Sunset => 'linear-gradient(135deg, #f97316, #f43f5e)',
            self::Violet => 'linear-gradient(135deg, #7c3aed, #c084fc)',
            self::Slate => 'linear-gradient(135deg, #1c1917, #57534e)',
        };
    }

    /**
     * A solid colour that matches the gradient, used for accents on the detail page.
     */
    public function accent(): string
    {
        return match ($this) {
            self::Ocean => '#2563eb',
            self::Sky => '#0284c7',
            self::Forest => '#059669',
            self::Sunset => '#ea580c',
            self::Violet => '#7c3aed',
            self::Slate => '#44403c',
        };
    }

    /**
     * Light gradients need dark text on top.
     */
    public function isLight(): bool
    {
        return $this === self::Sky;
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
