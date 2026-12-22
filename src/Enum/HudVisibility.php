<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum HudVisibility : int{
    use PacketIntEnumTrait;

    case HIDE = 0;
    case RESET = 1;
}
