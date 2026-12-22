<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryEmpty extends LegacyTelemetryData{

    public function __construct(){
        parent::__construct(LegacyTelemetryDataType::EMPTY);
    }
}
