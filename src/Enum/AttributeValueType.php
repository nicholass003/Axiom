<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

/**
 * Attribute value discriminator.
 *
 * The enum values are kept unchanged for backward compatibility. They are NOT the wire IDs:
 * the protocol encodes BOOL = 0, FLOAT = 1 and COLOR = 2. Use {@see toWireId()} /
 * {@see fromWireId()} when reading from or writing to the network stream.
 */
enum AttributeValueType : int{

    case FLOAT = 0;
    case COLOR = 1;
    case BOOL = 2;
    /** @since v2259 */
    case STRING = 3;
    /** @since v2272 */
    case LIGHTING = 4;
    /** @since v2272 */
    case ATMOSPHERE = 5;

    /**
     * Returns the protocol (wire) ID for this value type.
     */
    public function toWireId() : int{
        return match($this){
            self::BOOL => 0,
            self::FLOAT => 1,
            self::COLOR => 2,
            self::STRING => 3,
            self::LIGHTING => 4,
            self::ATMOSPHERE => 5,
        };
    }

    /**
     * Resolves an enum case from its protocol (wire) ID. Returns null for unknown IDs.
     */
    public static function fromWireId(int $id) : ?self{
        return match($id){
            0 => self::BOOL,
            1 => self::FLOAT,
            2 => self::COLOR,
            3 => self::STRING,
            4 => self::LIGHTING,
            5 => self::ATMOSPHERE,
            default => null,
        };
    }
}
