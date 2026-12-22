<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

/** @since v2272 */
final class ColorRgb{

    public function __construct(
        public readonly int $r,
        public readonly int $g,
        public readonly int $b
    ){}
}
