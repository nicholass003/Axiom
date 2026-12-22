<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryMobKilled extends LegacyTelemetryData{

    public function __construct(
        public readonly int $instigatorActorId,
        public readonly int $targetActorId,
        public readonly int $instigatorChildActorType,
        public readonly int $damageSource,
        public readonly int $tradeTier,
        public readonly string $traderName
    ){
        parent::__construct(LegacyTelemetryDataType::MOB_KILLED);
    }
}
