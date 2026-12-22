<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

final class LegacyTelemetryBellUsed extends LegacyTelemetryData{

    public function __construct(
        public readonly int $itemId
    ){
        parent::__construct(LegacyTelemetryDataType::BELL_USED);
    }
}
