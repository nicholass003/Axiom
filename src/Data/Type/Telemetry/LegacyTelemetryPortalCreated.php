<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryPortalCreated extends LegacyTelemetryData{

    public function __construct(
        public readonly int $dimensionId
    ){
        parent::__construct(LegacyTelemetryDataType::PORTAL_CREATED);
    }
}
