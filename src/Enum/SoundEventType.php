<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum SoundEventType : string{

    case UNKNOWN = "Unknown";
    case STOP = "Stop";

    public static function safe(string $value) : self{
        return self::tryFrom(ucwords(strtolower($value))) ?? self::UNKNOWN;
    }
}
