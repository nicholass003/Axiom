<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Skin;

class SkinAnimation{

    public function __construct(
        public readonly SkinImage $image,
        public readonly int $type,
        public readonly float $frames,
        /** @since v419 */
        public readonly int $expressionType
    ){}
}
