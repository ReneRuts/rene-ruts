<?php

namespace App\Enums;

enum EventType: string
{
    case TechMeet = 'tech-meet';
    case Event = 'event';

    public function label(): string
    {
        return __('pages.events.type.'.$this->value);
    }

    public function adminLabel(): string
    {
        return match ($this) {
            self::TechMeet => 'Tech&Meet',
            self::Event => 'Event',
        };
    }
}
