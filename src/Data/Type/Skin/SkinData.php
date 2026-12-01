<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Data\Type\Skin;

use Nicholass003\Axiom\Codec\Common\Color;

class SkinData{

    /**
     * @param SkinAnimation[] $animations
     * @param PersonaSkinPiece[] $personaPieces
     * @param PersonaPieceTintColor[] $pieceTintColors
     */
    public function __construct(
        public readonly string $skinId,
        public readonly string $playFabId,
        public readonly string $resourcePatch,
        public readonly SkinImage $skinImage,
        public readonly array $animations,
        public readonly SkinImage $capeImage,
        public readonly string $geometryData,
        public readonly string $geometryDataEngineVersion,
        public readonly string $animationData,
        public readonly string $capeId,
        public readonly string $fullSkinId,
        public readonly string $armSize,
        public readonly ?Color $skinColor,
        public readonly array $personaPieces,
        public readonly array $pieceTintColors,
        public readonly bool $isPremium,
        public readonly bool $isPersona,
        public readonly bool $isPersonaCapeOnClassic,
        public readonly bool $isPrimaryUser,
        public readonly bool $isOverride,
        public readonly bool $isVerified,
            /** @since v2168 */
            public readonly string $trustedSkinFlag = '',
            /** @since v2168 */
            public readonly string $profileHash = ''
        ){}

    /**
     * Since v2225 the PlayFab id is no longer part of the skin on the wire (it moved to PlayerListEntry).
     * This helper lets codecs carry it across versions.
     */
    public function withPlayFabId(string $playFabId) : self{
        return new self(
            $this->skinId,
            $playFabId,
            $this->resourcePatch,
            $this->skinImage,
            $this->animations,
            $this->capeImage,
            $this->geometryData,
            $this->geometryDataEngineVersion,
            $this->animationData,
            $this->capeId,
            $this->fullSkinId,
            $this->armSize,
            $this->skinColor,
            $this->personaPieces,
            $this->pieceTintColors,
            $this->isPremium,
            $this->isPersona,
            $this->isPersonaCapeOnClassic,
            $this->isPrimaryUser,
            $this->isOverride,
                $this->isVerified,
                $this->trustedSkinFlag,
                $this->profileHash
            );
    }
}
