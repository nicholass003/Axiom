<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Enum\AttributeEnvironmentPayloadType;

/** @since v2225 */
final class AttributeEnvironmentNoiseTransition extends AttributeEnvironmentPayload{

    public function __construct(
        public readonly AttributeValue $fromAttribute,
        public readonly AttributeValue $toAttribute,
        public readonly AttributeEnvironmentNoiseTransitionSettings $settings
    ){}

    public function getType() : AttributeEnvironmentPayloadType{
        return AttributeEnvironmentPayloadType::NOISE_TRANSITION;
    }
}
