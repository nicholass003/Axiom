<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Legacy;

/** @since v41 */
class ItemStack{

    public function __construct(
        public readonly int $id,
        public readonly int $count,
        public readonly int $damage,
        public readonly string $nbt
    ){}
}
