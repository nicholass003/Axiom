<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryCodeBuilderRuntimeAction extends LegacyTelemetryData{

    public function __construct(
        public readonly string $action
    ){
        parent::__construct(LegacyTelemetryDataType::CODE_BUILDER_RUNTIME_ACTION);
    }
}
