<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum PositionTrackingClientAction : int{
    use PacketIntEnumTrait;

    case QUERY = 0;
}
