<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Codec\v944\Serializer\Attribute;

use Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\Axiom\Data\Type\AttributeValueColorArray;
use Nicholass003\Axiom\Data\Type\Color;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\LE;

class AttributeValueColorArraySerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeValueColorArray{
		return new AttributeValueColorArray(
			value: new Color(
				red: LE::readUnsignedInt($in),
				green: LE::readUnsignedInt($in),
				blue: LE::readUnsignedInt($in),
				alpha: LE::readUnsignedInt($in)
			)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeValueColorArray);

		LE::writeUnsignedInt($out, $data->value->red);
		LE::writeUnsignedInt($out, $data->value->green);
		LE::writeUnsignedInt($out, $data->value->blue);
		LE::writeUnsignedInt($out, $data->value->alpha);
	}
}
