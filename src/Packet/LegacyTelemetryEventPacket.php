<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Packet;

use Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\Axiom\Data\Type\Telemetry\LegacyTelemetryData;
use Nicholass003\Axiom\Enum\LegacyTelemetryEventType;

class LegacyTelemetryEventPacket implements Packet{

    public const ID = PacketIds::LEGACY_TELEMETRY_EVENT;
    public const RECIPIENT = PacketRecipient::CLIENT;

    /** @deprecated v898 */
    public int $playerRuntimeId = 0;
    /** @deprecated v898 */
    public int $eventData = 0;
    public LegacyTelemetryEventType $type;
    /** @since v898 */
    public int $actorUniqueId = 0;
    /** @since v898 */
    public bool $usePlayerId = false;
    /** @since v898 */
    public ?LegacyTelemetryData $data = null;
}
