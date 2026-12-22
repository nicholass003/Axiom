<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum PlayerPermissions : int{
    use PacketIntEnumTrait;

    case VISITOR = 0;
    case MEMBER = 1;
    case OPERATOR = 2;
    case CUSTOM = 3;
}
