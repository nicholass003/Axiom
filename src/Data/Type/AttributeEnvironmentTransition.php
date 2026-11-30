<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Enum\AttributeEnvironmentPayloadType;

/** @since v2225 */
final class AttributeEnvironmentTransition extends AttributeEnvironmentPayload{

    public function __construct(
        public readonly AttributeValue $fromAttribute,
        public readonly AttributeValue $toAttribute,
        public readonly AttributeEnvironmentTransitionSettings $settings
    ){}

    public function getType() : AttributeEnvironmentPayloadType{
        return AttributeEnvironmentPayloadType::TRANSITION;
    }
}
