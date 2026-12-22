<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum ClientboundDebugRendererType : string{
    use OrdinalEnumTrait;

    case INVALID = "invalid";
    case CLEAR = "cleardebugmarkers";
    case ADD_CUBE = "adddebugmarkercube";
}
