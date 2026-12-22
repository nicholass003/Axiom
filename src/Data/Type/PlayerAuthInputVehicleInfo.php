<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

class PlayerAuthInputVehicleInfo{

    public function __construct(
        /** @since v662 */
        public readonly float $vehicleRotationX,
        /** @since v662 */
        public readonly float $vehicleRotationZ,
        public readonly int $predictedVehicleActorUniqueId
    ){}
}
