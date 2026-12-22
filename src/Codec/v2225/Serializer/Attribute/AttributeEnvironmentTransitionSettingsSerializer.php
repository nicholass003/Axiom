<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Codec\v2225\Serializer\Attribute;

use Nicholass003\Axiom\Codec\CodecHelper;
use Nicholass003\Axiom\Codec\CodecType;
use Nicholass003\Axiom\Codec\SerializerInterface;
use Nicholass003\Axiom\Codec\Support\StatelessForkable;
use Nicholass003\Axiom\Data\Type\AttributeEnvironmentTransitionSettings;
use Nicholass003\Axiom\Enum\CameraSetInstructionEaseType;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;

class AttributeEnvironmentTransitionSettingsSerializer implements SerializerInterface{
	use StatelessForkable;

	public function read(ByteBufferReader $in, CodecType $codec) : AttributeEnvironmentTransitionSettings{
		$totalTransitionTicks = VarInt::readUnsignedInt($in);
		$currentTransitionTicks = VarInt::readUnsignedInt($in);
		$rawEaseType = VarInt::readSignedInt($in);
		$easeType = CameraSetInstructionEaseType::safe($rawEaseType);
		if($easeType === CameraSetInstructionEaseType::UNKNOWN){
			throw new \RuntimeException("Unknown ease type $rawEaseType");
		}

		return new AttributeEnvironmentTransitionSettings(
			totalTransitionTicks: $totalTransitionTicks,
			currentTransitionTicks: $currentTransitionTicks,
			easeType: $easeType,
			clockName: CodecHelper::readString($in)
		);
	}

	public function write(ByteBufferWriter $out, mixed $data, CodecType $codec) : void{
		assert($data instanceof AttributeEnvironmentTransitionSettings);

		VarInt::writeUnsignedInt($out, $data->totalTransitionTicks);
		VarInt::writeUnsignedInt($out, $data->currentTransitionTicks);
		VarInt::writeSignedInt($out, $data->easeType->value);
		CodecHelper::writeString($out, $data->clockName);
	}
}
