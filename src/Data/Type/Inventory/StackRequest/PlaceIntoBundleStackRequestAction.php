<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Inventory\StackRequest;

use Nicholass003\Axiom\Enum\ItemStackRequestActionType;

/** @deprecated v712 */
class PlaceIntoBundleStackRequestAction extends ItemStackRequestAction{

    public function __construct(
        public readonly int $count,
        public readonly ItemStackRequestSlotInfo $source,
        public readonly ItemStackRequestSlotInfo $destination
    ){
        parent::__construct(ItemStackRequestActionType::PLACE_INTO_BUNDLE);
    }
}
