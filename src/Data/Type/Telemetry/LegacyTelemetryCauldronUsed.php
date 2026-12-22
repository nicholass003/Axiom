<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryCauldronUsed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $contentsColor,
        public readonly int $contentsType,
        public readonly int $fillLevel
    ){
        parent::__construct(LegacyTelemetryDataType::CAULDRON_USED);
    }
}
