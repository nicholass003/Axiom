<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

class Vec2{

    public function __construct(
        public readonly float $x,
        public readonly float $y
    ){}
}
