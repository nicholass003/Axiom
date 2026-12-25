<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Enum\AttributeValueColorType;

/** @since v2272 */
final class ColorRgb extends AttributeValueColorValue{

    public function __construct(
        public readonly int $r,
        public readonly int $g,
        public readonly int $b
    ){
        parent::__construct(AttributeValueColorType::RGB);
    }
}
