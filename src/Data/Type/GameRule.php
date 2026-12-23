<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

abstract class GameRule{

    public function __construct(
        /** @since v440 */
        public readonly bool $isPlayerModifiable
    ){}
}
