<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum SetScoreboardIdentityType : int{
    use PacketIntEnumTrait;

    case REGISTER_IDENTITY = 0;
    case CLEAR_IDENTITY = 1;
}
