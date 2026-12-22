<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Codec\v2272\Serializer\Attribute;

use Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\Axiom\Data\Type\AttributeValueAtmosphere;
use Nicholass003\Axiom\Data\Type\ColorRgb;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class AttributeValueAtmosphereSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeValueAtmosphere{
		$skyZenithColor = CodecHelper::readOptional($in, $this->readColor(...));
		$skyHorizonColor = CodecHelper::readOptional($in, $this->readColor(...));
		$horizonBlendMin = CodecHelper::readOptional($in, LE::readFloat(...));
		$horizonBlendStart = CodecHelper::readOptional($in, LE::readFloat(...));
		$horizonBlendMieStart = CodecHelper::readOptional($in, LE::readFloat(...));
		$horizonBlendMax = CodecHelper::readOptional($in, LE::readFloat(...));
		$rayleighStrength = CodecHelper::readOptional($in, LE::readFloat(...));
		$sunMieStrength = CodecHelper::readOptional($in, LE::readFloat(...));
		$moonMieStrength = CodecHelper::readOptional($in, LE::readFloat(...));
		$sunGlareShape = CodecHelper::readOptional($in, LE::readFloat(...));

		return new AttributeValueAtmosphere(
			operation: CodecHelper::readString($in),
			skyZenithColor: $skyZenithColor,
			skyHorizonColor: $skyHorizonColor,
			horizonBlendMin: $horizonBlendMin,
			horizonBlendStart: $horizonBlendStart,
			horizonBlendMieStart: $horizonBlendMieStart,
			horizonBlendMax: $horizonBlendMax,
			rayleighStrength: $rayleighStrength,
			sunMieStrength: $sunMieStrength,
			moonMieStrength: $moonMieStrength,
			sunGlareShape: $sunGlareShape
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeValueAtmosphere);

		CodecHelper::writeOptional($out, $data->skyZenithColor, $this->writeColor(...));
		CodecHelper::writeOptional($out, $data->skyHorizonColor, $this->writeColor(...));
		CodecHelper::writeOptional($out, $data->horizonBlendMin, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->horizonBlendStart, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->horizonBlendMieStart, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->horizonBlendMax, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->rayleighStrength, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->sunMieStrength, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->moonMieStrength, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->sunGlareShape, LE::writeFloat(...));
		CodecHelper::writeString($out, $data->operation);
	}

	private function readColor(ByteBufferReader $in) : ColorRgb{
		return new ColorRgb(LE::readSignedInt($in), LE::readSignedInt($in), LE::readSignedInt($in));
	}

	private function writeColor(ByteBufferWriter $out, ColorRgb $color) : void{
		LE::writeSignedInt($out, $color->r);
		LE::writeSignedInt($out, $color->g);
		LE::writeSignedInt($out, $color->b);
	}
}
