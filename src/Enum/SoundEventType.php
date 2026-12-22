<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum SoundEventType : string{
    use OrdinalEnumTrait;

    case STOP = "stop";
}
