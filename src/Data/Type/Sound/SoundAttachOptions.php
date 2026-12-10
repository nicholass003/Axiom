<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Sound;

/** @since v2259 */
class SoundAttachOptions{

    public function __construct(
        public readonly int $actorRuntimeId
    ){}
}
