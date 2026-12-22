<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum InventoryActionSourceType : int{
    use PacketIntEnumTrait;

    case CONTAINER = 0;
    case GLOBAL = 1;
    case WORLD = 2;
    case CREATIVE = 3;
    case TODO = 99999;
}
