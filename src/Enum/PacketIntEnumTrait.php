<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

use InvalidArgumentException;

trait PacketIntEnumTrait{

    public static function fromPacket(int $value) : self{
        return self::tryFrom($value) ?? throw new InvalidArgumentException("Invalid value $value for " . static::class);
    }

    public function toPacket() : int{
        return $this->value;
    }
}
