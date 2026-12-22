<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum AgentAnimationType : int{
    use PacketIntEnumTrait;

    case ARM_SWING = 0;
    case SHRUG = 1;
}
