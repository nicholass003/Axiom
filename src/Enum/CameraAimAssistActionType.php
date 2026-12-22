<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum CameraAimAssistActionType : int{
    use PacketIntEnumTrait;

    case SET = 0;
    case CLEAR = 1;
}
