<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum SoundEventType : string{

    case UNKNOWN = "";
    case STOP = "stop";

    public static function safe(string $value) : self{
        return self::tryFrom(strtolower($value)) ?? self::UNKNOWN;
    }
}
