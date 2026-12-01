<?php

declare(strict_types=1);

/*
 * Since v2225 the PlayFab id travels in the PlayerList entry instead of the skin. The v2225
 * codec must still put it into the decoded skin, because older protocols write it from there.
 *
 * Run: php tests/player-list-playfab-id.php
 */

use Nicholass003\Axiom\Axiom;
use Nicholass003\Axiom\Codec\Common\Color;
use Nicholass003\Axiom\Data\Type\PlayerListEntry;
use Nicholass003\Axiom\Data\Type\Skin\SkinData;
use Nicholass003\Axiom\Data\Type\Skin\SkinImage;
use Nicholass003\Axiom\Enum\PlayerListType;
use Nicholass003\Axiom\Packet\PacketIds;
use Nicholass003\Axiom\Packet\PlayerListPacket;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;

require __DIR__ . "/../vendor/autoload.php";

$passed = 0;
$failed = 0;

function check(string $name, mixed $expected, mixed $actual) : void{
    global $passed, $failed;
    if($expected === $actual){
        ++$passed;
        return;
    }
    ++$failed;
    echo "FAIL $name: expected ", var_export($expected, true), ", got ", var_export($actual, true), "\n";
}

function skin(string $playFabId) : SkinData{
    return new SkinData(
        skinId: "skin",
        playFabId: $playFabId,
        resourcePatch: "{}",
        skinImage: new SkinImage(64, 32, str_repeat("\x01", 8192)),
        animations: [],
        capeImage: new SkinImage(0, 0, ""),
        geometryData: "geometry",
        geometryDataEngineVersion: "1.0.0",
        animationData: "",
        capeId: "",
        fullSkinId: "full",
        armSize: "wide",
        skinColor: Color::fromARGB(0xff112233),
        personaPieces: [],
        pieceTintColors: [],
        isPremium: false,
        isPersona: false,
        isPersonaCapeOnClassic: false,
        isPrimaryUser: true,
        isOverride: false,
        isVerified: true,
        trustedSkinFlag: "true",
        profileHash: "hash"
    );
}

function encode(int $protocol, object $packet) : string{
    $builder = Axiom::for($protocol);
    $out = new ByteBufferWriter();
    $builder->get($packet::ID)->encode($out, $packet, $builder->getCodecType());
    return $out->getData();
}

function decode(int $protocol, int $packetId, string $bytes) : object{
    $builder = Axiom::for($protocol);
    $in = new ByteBufferReader($bytes);
    $packet = $builder->get($packetId)->decode($in, $builder->getCodecType());
    check("v$protocol consumes the packet", 0, $in->getUnreadLength());
    return $packet;
}

$ids = ["pf-one", "pf-two"];
$packet = new PlayerListPacket();
$packet->type = PlayerListType::ADD;
foreach($ids as $index => $id){
    $packet->entries[] = new PlayerListEntry(
        "00112233-4455-6677-8899-aabbccddee0$index",
        $index + 1,
        "player$index",
        "xuid",
        "chat",
        1,
        skin($id),
        false,
        false,
        false,
        0xffffffff,
        null,
        PlayerListType::ADD,
        $id
    );
}

$bytes = encode(2225, $packet);
$decoded = decode(2225, PacketIds::PLAYER_LIST, $bytes);
check("entry count", 2, count($decoded->entries));
foreach($ids as $index => $id){
    check("entry $index id", $id, $decoded->entries[$index]->playFabId);
    check("entry $index skin id", $id, $decoded->entries[$index]->skinData->playFabId);
    //loose comparison covers every property of the skin and its nested values
    check("entry $index skin unchanged", true, $decoded->entries[$index]->skinData == skin($id));
}
check("v2225 re-encode", bin2hex($bytes), bin2hex(encode(2225, $decoded)));

//translation to older protocols, which only know the id inside the skin
foreach([2193, 2168, 1001, 844] as $protocol){
    $translated = encode($protocol, $decoded);
    $older = decode($protocol, PacketIds::PLAYER_LIST, $translated);
    check("v$protocol keeps the ids", $ids, array_map(fn(PlayerListEntry $entry) => $entry->skinData->playFabId, $older->entries));
    echo "translated v$protocol ", md5($translated), "\n";
}

//outside the player list there is no id to restore
$codecType = Axiom::for(2225)->getCodecType();
$out = new ByteBufferWriter();
$codecType->write(SkinData::class, $out, skin("ignored"));
check("skin serializer alone", "", $codecType->read(SkinData::class, new ByteBufferReader($out->getData()))->playFabId);

echo "play fab id: $passed passed, $failed failed\n";
exit($failed === 0 ? 0 : 1);
