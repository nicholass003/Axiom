<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum HandSlot : int{
    use PacketIntEnumTrait;

    case MAINHAND = 0;
    case OFFHAND = 1;
}
