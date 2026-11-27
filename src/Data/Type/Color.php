<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

class Color{

    public function __construct(
        public readonly int $red,
        public readonly int $green,
        public readonly int $blue,
        public readonly int $alpha = 1,
        public readonly string $hex = ''
    ){}
}
