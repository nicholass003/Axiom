<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

abstract class LegacyTelemetryData{

    public function __construct(
        public readonly LegacyTelemetryDataType $type
    ){}
}
