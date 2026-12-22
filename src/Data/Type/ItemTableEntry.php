<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

/** @deprecated v776 */
class ItemTableEntry{

    public function __construct(
        public readonly string $stringId,
        public readonly int $numericId,
        public readonly bool $componentBased
    ){}
}
