<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryPortalUsed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $sourceDimensionId,
        public readonly int $targetDimensionId
    ){
        parent::__construct(LegacyTelemetryDataType::PORTAL_USED);
    }
}
