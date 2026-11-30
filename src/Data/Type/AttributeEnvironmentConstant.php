<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Enum\AttributeEnvironmentPayloadType;

/** @since v2225 */
final class AttributeEnvironmentConstant extends AttributeEnvironmentPayload{

    public function __construct(
        public readonly AttributeValue $attribute
    ){}

    public function getType() : AttributeEnvironmentPayloadType{
        return AttributeEnvironmentPayloadType::CONSTANT;
    }
}
