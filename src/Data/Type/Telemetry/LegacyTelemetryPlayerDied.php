<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Telemetry;

use Nicholass003\Axiom\Enum\LegacyTelemetryDataType;

/** @since v898 */
final class LegacyTelemetryPlayerDied extends LegacyTelemetryData{

    public function __construct(
        public readonly int $instigatorActorId,
        public readonly int $instigatorMobVariant,
        public readonly int $damageSource,
        public readonly bool $diedInRaid
    ){
        parent::__construct(LegacyTelemetryDataType::PLAYER_DIED);
    }
}
