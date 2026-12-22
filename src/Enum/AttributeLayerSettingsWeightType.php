<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum AttributeLayerSettingsWeightType : int{
    use PacketIntEnumTrait;

    case FLOAT = 0;
    case STRING = 1;
}
