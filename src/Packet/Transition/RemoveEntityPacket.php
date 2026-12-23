<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Packet\Transition;

use Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class RemoveEntityPacket implements Packet{

    public const ID = PacketIds::REMOVE_ENTITY;
    public const RECIPIENT = PacketRecipient::CLIENT;

    public int $actorUniqueId;
}
