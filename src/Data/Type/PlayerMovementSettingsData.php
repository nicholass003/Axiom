<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Enum\ServerAuthMovementMode;

class PlayerMovementSettingsData{

    public function __construct(
        public readonly int $rewindHistorySize,
        public readonly bool $serverAuthoritativeBlockBreaking,
        /** @deprecated v818 */
        public readonly ServerAuthMovementMode $movementMode = ServerAuthMovementMode::SERVER_AUTHORITATIVE_V3
    ){}
}
