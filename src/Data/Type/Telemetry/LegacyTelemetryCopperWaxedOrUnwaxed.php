<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryCopperWaxedOrUnwaxed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $blockId
    ){
        parent::__construct(LegacyTelemetryDataType::COPPER_WAXED_OR_UNWAXED);
    }
}
