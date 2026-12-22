<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetrySlashCommand extends LegacyTelemetryData{

    public function __construct(
        public readonly int $successCount,
        public readonly int $errorCount,
        public readonly string $commandName,
        public readonly string $errorList
    ){
        parent::__construct(LegacyTelemetryDataType::SLASH_COMMAND);
    }
}
