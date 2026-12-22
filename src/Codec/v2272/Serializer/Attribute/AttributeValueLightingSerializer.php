<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Codec\v2272\Serializer\Attribute;

use Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\Axiom\Data\Type\AttributeValueLighting;
use Nicholass003\Axiom\Data\Type\ColorRgb;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class AttributeValueLightingSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeValueLighting{
		$sunIlluminance = CodecHelper::readOptional($in, LE::readFloat(...));
		$sunColor = CodecHelper::readOptional($in, $this->readColor(...));
		$moonIlluminance = CodecHelper::readOptional($in, LE::readFloat(...));
		$moonColor = CodecHelper::readOptional($in, $this->readColor(...));
		$orbitalOffsetDegrees = CodecHelper::readOptional($in, LE::readFloat(...));
		$flashIlluminance = CodecHelper::readOptional($in, LE::readFloat(...));
		$flashColor = CodecHelper::readOptional($in, $this->readColor(...));
		$emissiveDesaturation = CodecHelper::readOptional($in, LE::readFloat(...));
		$ambientIlluminance = CodecHelper::readOptional($in, LE::readFloat(...));
		$ambientColor = CodecHelper::readOptional($in, $this->readColor(...));
		$skyIntensity = CodecHelper::readOptional($in, LE::readFloat(...));

		return new AttributeValueLighting(
			operation: CodecHelper::readString($in),
			sunIlluminance: $sunIlluminance,
			sunColor: $sunColor,
			moonIlluminance: $moonIlluminance,
			moonColor: $moonColor,
			orbitalOffsetDegrees: $orbitalOffsetDegrees,
			flashIlluminance: $flashIlluminance,
			flashColor: $flashColor,
			emissiveDesaturation: $emissiveDesaturation,
			ambientIlluminance: $ambientIlluminance,
			ambientColor: $ambientColor,
			skyIntensity: $skyIntensity
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeValueLighting);

		CodecHelper::writeOptional($out, $data->sunIlluminance, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->sunColor, $this->writeColor(...));
		CodecHelper::writeOptional($out, $data->moonIlluminance, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->moonColor, $this->writeColor(...));
		CodecHelper::writeOptional($out, $data->orbitalOffsetDegrees, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->flashIlluminance, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->flashColor, $this->writeColor(...));
		CodecHelper::writeOptional($out, $data->emissiveDesaturation, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->ambientIlluminance, LE::writeFloat(...));
		CodecHelper::writeOptional($out, $data->ambientColor, $this->writeColor(...));
		CodecHelper::writeOptional($out, $data->skyIntensity, LE::writeFloat(...));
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
