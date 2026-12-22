<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type;

use Nicholass003\Axiom\Codec\Common\BitSet;
use Nicholass003\Axiom\Data\Type\Inventory\StackRequest\ItemStackRequest;
use Nicholass003\Axiom\Enum\InputMode;
use Nicholass003\Axiom\Enum\PlayMode;

class PlayerAuthInputData{

    /**
     * @param list<PlayerBlockActionStopBreak|PlayerBlockActionWithBlockInfo>|null $blockActions
     */
    public function __construct(
        public readonly Vec3 $position,
        public readonly float $pitch,
        public readonly float $yaw,
        public readonly float $headYaw,
        public readonly float $moveVecX,
        public readonly float $moveVecZ,
        public readonly BitSet $inputFlags,
        public readonly InputMode $inputMode,
        public readonly PlayMode $playMode,
        public readonly int $interactionMode,
        /** @since v748 */
        public readonly Vec2 $interactRotation,
        public readonly int $tick,
        public readonly Vec3 $delta,
        public readonly ?ItemInteractionData $itemInteractionData,
        public readonly ?ItemStackRequest $itemStackRequest,
        public readonly ?array $blockActions,
        /** @since v649 */
        public readonly ?PlayerAuthInputVehicleInfo $vehicleInfo,
        public readonly float $analogMoveVecX,
        public readonly float $analogMoveVecZ,
        /** @since v748 */
        public readonly Vec3 $cameraOrientation,
        /** @since v766 */
        public readonly Vec2 $rawMove,
        /** @deprecated v748 */
        public readonly ?Vec3 $vrGazeDirection = null
    ){}
}
