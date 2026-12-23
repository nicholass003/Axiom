<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Packet\Transition;

use Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\Axiom\Packet\Packet;

/** @since v81 */
class SetDifficultyPacket implements Packet{

    public const ID = PacketIds::SET_DIFFICULTY;
    public const RECIPIENT = PacketRecipient::BOTH;

    public int $difficulty;
}
