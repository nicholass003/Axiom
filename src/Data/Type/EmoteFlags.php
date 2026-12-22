<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

final class EmoteFlags{

    public function __construct(
        public readonly int $flags
    ){}
}
