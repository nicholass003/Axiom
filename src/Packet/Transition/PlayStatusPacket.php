<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Packet\Transition;

use Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\Axiom\Enum\PlayStatusType;
use Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class PlayStatusPacket implements Packet{

    public const ID = PacketIds::PLAY_STATUS;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public PlayStatusType $status;
}
