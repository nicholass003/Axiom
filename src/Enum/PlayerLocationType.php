<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum PlayerLocationType : int{
    use PacketIntEnumTrait;

    case COORDINATES = 0;
    case HIDE = 1;
}
