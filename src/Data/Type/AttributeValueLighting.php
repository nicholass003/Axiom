<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Enum\AttributeValueType;

/** @since v2272 */
class AttributeValueLighting extends AttributeValue{

    public const OPERATION_OVERRIDE = "override";
    public const OPERATION_ALPHA_BLEND = "alpha_blend";

    public function __construct(
        public readonly string $operation,
        public readonly ?float $sunIlluminance = null,
        public readonly ?ColorRgb $sunColor = null,
        public readonly ?float $moonIlluminance = null,
        public readonly ?ColorRgb $moonColor = null,
        public readonly ?float $orbitalOffsetDegrees = null,
        public readonly ?float $flashIlluminance = null,
        public readonly ?ColorRgb $flashColor = null,
        public readonly ?float $emissiveDesaturation = null,
        public readonly ?float $ambientIlluminance = null,
        public readonly ?ColorRgb $ambientColor = null,
        public readonly ?float $skyIntensity = null
    ){
        parent::__construct(AttributeValueType::LIGHTING);
    }
}
