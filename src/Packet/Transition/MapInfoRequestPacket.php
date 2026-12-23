<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Packet\Transition;

use Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class MapInfoRequestPacket implements Packet{

    public const ID = PacketIds::MAP_INFO_REQUEST;
    public const RECIPIENT = PacketRecipient::SERVER;

    public int $mapId;
}
