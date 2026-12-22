<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryTargetBlockHit extends LegacyTelemetryData{

    public function __construct(
        public readonly int $redstoneLevel
    ){
        parent::__construct(LegacyTelemetryDataType::TARGET_BLOCK_HIT);
    }
}
