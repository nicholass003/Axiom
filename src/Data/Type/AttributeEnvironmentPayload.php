<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Enum\AttributeEnvironmentPayloadType;

/** @since v2225 */
abstract class AttributeEnvironmentPayload{

    abstract public function getType() : AttributeEnvironmentPayloadType;
}
