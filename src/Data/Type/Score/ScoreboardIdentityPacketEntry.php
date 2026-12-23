<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Score;

class ScoreboardIdentityPacketEntry{

    public function __construct(
        public readonly int $scoreboardId,
        /** @since v291 */
        public readonly ?int $actorUniqueId = null,
        /** @deprecated v291 */
        public readonly ?string $uuid = null
    ){}
}
