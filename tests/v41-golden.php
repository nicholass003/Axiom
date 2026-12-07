<?php

declare(strict_types=1);

/*
 * Golden byte tests for protocol 41 (0.14.0.1 alpha).
 *
 * Every expected byte string is written by hand from the packet layouts in PocketMine-MP
 * commit bc3dca473, never produced by Axiom's encoder. These are not captures from a real
 * client.
 *
 * Run: php tests/v41-golden.php
 */

use Nicholass003\Axiom\Axiom;
use Nicholass003\Axiom\Data\PacketRecipient;
use Nicholass003\Axiom\Packet\Legacy\BatchPacket;
use Nicholass003\Axiom\Packet\Legacy\DisconnectPacket;
use Nicholass003\Axiom\Packet\Legacy\LoginPacket;
use Nicholass003\Axiom\Packet\Legacy\PlayStatusPacket;
use Nicholass003\Axiom\Packet\Legacy\TextPacket;
use Nicholass003\Axiom\Codec\LegacyFraming;
use Nicholass003\Axiom\Data\Type\Legacy\ItemStack;
use pmmp\encoding\DataDecodeException;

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
    $show = fn(mixed $v) : string => is_string($v) ? bin2hex(substr($v, 0, 80)) . " (" . strlen($v) . " bytes)" : var_export($v, true);
    echo "FAIL $name\n  expected: " . $show($expected) . "\n  actual:   " . $show($actual) . "\n";
}

function rejects(string $name, string $exception, Closure $action) : void{
    try{
        $action();
        check($name, $exception, "no exception");
    }catch(\Throwable $e){
        //instanceof, because the encoding polyfill declares DataDecodeException as a class alias
        check($name . " (" . $e::class . ")", true, $e instanceof $exception);
    }
}

function hex(string $hex) : string{
    return hex2bin(str_replace(" ", "", $hex));
}

/** zlib stream with one stored (uncompressed) block, built without calling zlib */
function stored(string $data) : string{
    $length = strlen($data);
    return hex("7801 01") . pack("v", $length) . pack("v", $length ^ 0xffff) . $data . hash("adler32", $data, true);
}

/** [int32 BE length][data] */
function block(string $data) : string{
    return pack("N", strlen($data)) . $data;
}

function batchPayload(string $entries) : string{
    return hex("8e 92") . block(stored($entries));
}

$v41 = Axiom::for(41);

$ids = array_keys($v41->getCodecs());
sort($ids);
check("registry ids", [0x8f, 0x90, 0x91, 0x92, 0x93, 0x94, 0x95, 0x96, 0x97, 0x98, 0x99, 0x9a, 0x9b, 0x9c, 0x9d, 0x9e, 0x9f, 0xa4, 0xa7, 0xa8, 0xa9, 0xaa, 0xab, 0xad, 0xb0, 0xb1, 0xb2, 0xb3, 0xb4, 0xb5, 0xb6, 0xb7, 0xb8, 0xb9, 0xba, 0xbb, 0xbc, 0xbf, 0xc0, 0xc3], $ids);
check("registry protocol", 41, $v41->getProtocolVersion());
check("registry version", "0.14.0", $v41->getMinecraftVersion());

//Login
$skin = str_repeat("\xab", 16384);
$loginBody = hex("0005") . "Steve"
    . hex("00000029 00000029")
    . hex("0102030405060708")
    . hex("00112233445566778899aabbccddeeff")
    . hex("000f") . "127.0.0.1:19132"
    . hex("0006") . "secret"
    . hex("000f") . "Standard_Custom"
    . hex("4000") . $skin;
$loginFrame = hex("8e 8f") . $loginBody;
$loginFields = [
    "username" => "Steve",
    "protocol1" => 41,
    "protocol2" => 41,
    "clientId" => 0x0102030405060708,
    "clientUUID" => hex("00112233445566778899aabbccddeeff"),
    "serverAddress" => "127.0.0.1:19132",
    "clientSecret" => "secret",
    "skinName" => "Standard_Custom",
    "skin" => $skin,
];

$login = LegacyFraming::decode($loginFrame, $v41);
check("login class", LoginPacket::class, $login::class);
check("login fields", $loginFields, get_object_vars($login));
check("login encode", $loginFrame, LegacyFraming::encode($login, $v41));

//older protocol: only the first three fields are read
$oldHead = hex("0003") . "Old" . hex("00000027 00000027");
$old = LegacyFraming::decode(hex("8e 8f") . $oldHead . hex("deadbeef"), $v41);
check("old login protocol", 39, $old->protocol1);
check("old login skipped fields", ["", 0, ""], [$old->clientUUID, $old->clientId, $old->skin]);
check("old login encode", hex("8e 8f") . $oldHead, LegacyFraming::encode($old, $v41));

//PlayStatus
foreach([
    PlayStatusPacket::LOGIN_SUCCESS => "00000000",
    PlayStatusPacket::LOGIN_FAILED_CLIENT => "00000001",
    PlayStatusPacket::LOGIN_FAILED_SERVER => "00000002",
    PlayStatusPacket::PLAYER_SPAWN => "00000003",
] as $status => $bytes){
    $pk = new PlayStatusPacket();
    $pk->status = $status;
    check("play status $status encode", hex("8e 90 $bytes"), LegacyFraming::encode($pk, $v41));
    check("play status $status decode", $status, LegacyFraming::decode(hex("8e 90 $bytes"), $v41)->status);
}

//Disconnect, including a length that is negative when read as signed
foreach(["empty" => ["0000", ""], "text" => ["0003", "bye"], "unsigned length" => ["9c40", str_repeat("a", 40000)], "maximum length" => ["ffff", str_repeat("b", 65535)]] as $name => [$length, $message]){
    $frame = hex("8e 91 $length") . $message;
    $pk = LegacyFraming::decode($frame, $v41);
    check("disconnect $name decode", $message, $pk->message);
    check("disconnect $name encode", $frame, LegacyFraming::encode($pk, $v41));
}

//Text, one case per branch
$texts = [
    "raw" => [hex("8e 93 00 0002") . "hi", TextPacket::TYPE_RAW, "", "hi", []],
    "chat" => [hex("8e 93 01 0002") . "Al" . hex("0002") . "yo", TextPacket::TYPE_CHAT, "Al", "yo", []],
    "translation" => [hex("8e 93 02 0003") . "%ab" . hex("02 0001") . "x" . hex("0002") . "yz", TextPacket::TYPE_TRANSLATION, "", "%ab", ["x", "yz"]],
    "translation without parameters" => [hex("8e 93 02 0001") . "k" . hex("00"), TextPacket::TYPE_TRANSLATION, "", "k", []],
    "popup" => [hex("8e 93 03 0001") . "s" . hex("0001") . "p", TextPacket::TYPE_POPUP, "s", "p", []],
    "tip" => [hex("8e 93 04 0001") . "t", TextPacket::TYPE_TIP, "", "t", []],
    "system" => [hex("8e 93 05 0001") . "m", TextPacket::TYPE_SYSTEM, "", "m", []],
];
foreach($texts as $name => [$frame, $type, $source, $message, $parameters]){
    $pk = LegacyFraming::decode($frame, $v41);
    check("text $name decode", [$type, $source, $message, $parameters], [$pk->type, $pk->source, $pk->message, $pk->parameters]);
    check("text $name encode", $frame, LegacyFraming::encode($pk, $v41));
}

//serverbound batch: entries carry the prefix
$serverEntries = block($loginFrame);
$batch = LegacyFraming::decode(batchPayload($serverEntries), $v41);
check("serverbound batch recipient", PacketRecipient::SERVER, $batch->recipient);
check("serverbound batch count", 1, count($batch->packets));
check("serverbound batch login", $loginFields, get_object_vars($batch->packets[0]));

//clientbound batch: entries start with the packet ID
$clientEntries = block(hex("90 00000000")) . block(hex("91 0003") . "bye");
$batch = LegacyFraming::decode(batchPayload($clientEntries), $v41);
check("clientbound batch recipient", PacketRecipient::CLIENT, $batch->recipient);
check("clientbound batch classes", [PlayStatusPacket::class, DisconnectPacket::class], array_map(get_class(...), $batch->packets));

//compressed bytes depend on the zlib build, so the framing and decompressed content are compared
foreach(["serverbound" => [PacketRecipient::SERVER, $serverEntries, [$login]], "clientbound" => [PacketRecipient::CLIENT, $clientEntries, $batch->packets]] as $name => [$recipient, $entries, $packets]){
    $pk = new BatchPacket();
    $pk->recipient = $recipient;
    $pk->packets = $packets;
    $encoded = LegacyFraming::encode($pk, $v41);
    check("$name batch header", hex("8e 92"), substr($encoded, 0, 2));
    check("$name batch length", strlen($encoded) - 6, unpack("N", $encoded, 2)[1]);
    check("$name batch zlib header", "\x78", $encoded[6]);
    check("$name batch content", $entries, zlib_decode(substr($encoded, 6)));
}

//Login -> PlayStatus
$received = LegacyFraming::decode(batchPayload(block($loginFrame)), $v41)->packets[0];
$reply = new PlayStatusPacket();
$reply->status = match($received->protocol1 <=> 41){
    -1 => PlayStatusPacket::LOGIN_FAILED_CLIENT,
    0 => PlayStatusPacket::LOGIN_SUCCESS,
    1 => PlayStatusPacket::LOGIN_FAILED_SERVER,
};
check("login flow reply", hex("8e 90 00000000"), LegacyFraming::encode($reply, $v41));

//malformed input
$bad = [
    "empty payload" => "",
    "missing prefix" => hex("90 00000000"),
    "prefix only" => hex("8e"),
    "unknown packet" => hex("8e 9a 00000000"),
    "trailing bytes" => hex("8e 90 00000000 ff"),
    "truncated login" => substr($loginFrame, 0, -1),
    "truncated play status" => hex("8e 90 000000"),
    "batch negative length" => hex("8e 92 ffffffff"),
    "batch truncated" => substr(batchPayload($clientEntries), 0, -1),
    "batch not zlib" => hex("8e 92 00000004 deadbeef"),
    "batch entry negative length" => batchPayload(hex("ffffffff")),
    "batch entry too long" => batchPayload(hex("00000009 90 00000000")),
    "batch entry empty" => batchPayload(block("")),
    "batch entry prefix only" => batchPayload(block(hex("8e"))),
    "batch mixed prefix" => batchPayload(block(hex("8e 90 00000000")) . block(hex("90 00000000"))),
    "batch nested" => batchPayload(block(hex("92 00000000"))),
    "batch entry unknown packet" => batchPayload(block(hex("9a 00000000"))),
    "batch entry trailing bytes" => batchPayload(block(hex("90 00000000 ff"))),
];
foreach($bad as $name => $payload){
    rejects($name, DataDecodeException::class, fn() => LegacyFraming::decode($payload, $v41));
}

rejects("encode string too long", \InvalidArgumentException::class, function() use ($v41) : void{
    $pk = new DisconnectPacket();
    $pk->message = str_repeat("a", 65536);
    LegacyFraming::encode($pk, $v41);
});
rejects("encode batch without direction", \InvalidArgumentException::class, function() use ($v41) : void{
    $pk = new BatchPacket();
    $pk->recipient = PacketRecipient::BOTH;
    LegacyFraming::encode($pk, $v41);
});
rejects("encode nested batch", \InvalidArgumentException::class, function() use ($v41) : void{
    $pk = new BatchPacket();
    $pk->packets = [new BatchPacket()];
    LegacyFraming::encode($pk, $v41);
});

//join and movement packets (PocketMine-MP 05530bedc), identical in 41 and 45
$cases = [
    "start game" => [hex("8e 95 ffffffff 00 00000001 00000000 0000000000000000 00000008 00000004 fffffff8 41080000 40800000 c1080000 00"),
        ["seed" => -1, "dimension" => 0, "generator" => 1, "gamemode" => 0, "eid" => 0, "spawnX" => 8, "spawnY" => 4, "spawnZ" => -8, "x" => 8.5, "y" => 4.0, "z" => -8.5, "unknown" => 0]],
    "set time stopped" => [hex("8e 94 000012c0 00"), ["time" => 4800, "started" => false]],
    "set time started" => [hex("8e 94 00000001 01"), ["started" => true, "time" => 1]],
    "set spawn position" => [hex("8e b1 00000008 00000004 fffffff8"), ["x" => 8, "y" => 4, "z" => -8]],
    "set health" => [hex("8e b0 00000014"), ["health" => 20]],
    "set difficulty" => [hex("8e c0 00000001"), ["difficulty" => 1]],
    "adventure settings" => [hex("8e bc 00000040"), ["flags" => 0x40]],
    "respawn" => [hex("8e b3 41080000 40800000 c1080000"), ["x" => 8.5, "y" => 4.0, "z" => -8.5]],
    "move player" => [hex("8e 9d 0000000000000007 3f800000 40b40000 c0000000 42b40000 42340000 c1f00000 01 01"),
        ["eid" => 7, "x" => 1.0, "y" => 5.625, "z" => -2.0, "yaw" => 90.0, "bodyYaw" => 45.0, "pitch" => -30.0, "mode" => 1, "onGround" => true]],
    "player action" => [hex("8e ab 0000000000000000 00000008 00000001 00000002 00000003 ffffffff"),
        ["eid" => 0, "action" => 8, "x" => 1, "y" => 2, "z" => 3, "face" => -1]],
    "full chunk data" => [hex("8e bf ffffffff 00000002 00 00000003") . "abc", ["chunkX" => -1, "chunkZ" => 2, "order" => 0, "data" => "abc"]],
];
foreach($cases as $name => [$frame, $expected]){
    $pk = LegacyFraming::decode($frame, $v41);
    $actual = get_object_vars($pk);
    ksort($actual);
    ksort($expected);
    check("$name decode", $expected, $actual);
    check("$name encode", $frame, LegacyFraming::encode($pk, $v41));
}
rejects("chunk negative length", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e bf 00000000 00000000 00 ffffffff"), $v41));

//container contents: the item NBT length is big endian in 41 and little endian in 45
$item = ["id" => 1, "count" => 64, "damage" => -1, "nbt" => "ab"];
$empty = ["id" => 0, "count" => 0, "damage" => 0, "nbt" => ""];
//41 is checked again last, so building 45 must not have changed its serializer
foreach([[41, "0002"], [45, "0200"], [41, "0002"]] as [$protocol, $nbtLength]){
    $codecs = Axiom::for($protocol);
    $inventory = hex("8e b9 00 0002 0001 40 ffff $nbtLength 6162 0000 0001 00000009");
    $pk = LegacyFraming::decode($inventory, $codecs);
    check("v$protocol inventory decode", [0, [$item, $empty], [9]], [$pk->windowid, array_map(get_object_vars(...), $pk->slots), $pk->hotbar]);
    check("v$protocol inventory encode", $inventory, LegacyFraming::encode($pk, $codecs));
    $creative = hex("8e b9 79 0000 0000");
    check("v$protocol empty creative", $creative, LegacyFraming::encode(LegacyFraming::decode($creative, $codecs), $codecs));
    rejects("v$protocol hotbar outside the inventory", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e b9 79 0000 0001 00000009"), $codecs));
}

rejects("item NBT too long", \InvalidArgumentException::class, function() use ($v41) : void{
    $v41->getCodecType()->write(ItemStack::class, new \pmmp\encoding\ByteBufferWriter(), new ItemStack(1, 1, 0, str_repeat("a", 65536)));
});

//bytes captured from a real 0.14.0 client (protocol 45), they hold no personal data
$captured = [
    "move player" => ["8e9d0000000000000000 41080000 40b3d70a 41080000 00000000 00000000 00000000 01 00",
        ["eid" => 0, "x" => 8.5, "z" => 8.5, "yaw" => 0.0, "bodyYaw" => 0.0, "pitch" => 0.0, "mode" => 1, "onGround" => false]],
    "player action" => ["8eab 0000000000000000 00000001 00000000 00000000 00000000 00000000", ["eid" => 0, "action" => 1, "x" => 0, "y" => 0, "z" => 0, "face" => 0]],
    "animate" => ["8eb2 01 0000000000000000", ["action" => 1, "eid" => 0]],
    "remove block" => ["8e9e 0000000000000000 00000005 00000007 03", ["eid" => 0, "x" => 5, "z" => 7, "y" => 3]],
    "remove another block" => ["8e9e 0000000000000000 00000004 00000008 03", ["eid" => 0, "x" => 4, "z" => 8, "y" => 3]],
    "request chunk radius" => ["8ec8 00000008", ["radius" => 8]],
];
foreach($captured as $name => [$bytes, $expected]){
    $frame = hex($bytes);
    $pk = LegacyFraming::decode($frame, Axiom::for(45));
    $actual = array_intersect_key(get_object_vars($pk), $expected);
    ksort($actual);
    ksort($expected);
    check("captured $name decode", $expected, $actual);
    check("captured $name encode", $frame, LegacyFraming::encode($pk, Axiom::for(45)));
}
//eight slots sent while joining: window 0x7a, slot 10 to 17, hotbar 1 to 8, empty
foreach(range(1, 8) as $hotbar){
    $frame = hex("8eb7 7a") . pack("n3", 9 + $hotbar, $hotbar, 0);
    $pk = LegacyFraming::decode($frame, Axiom::for(45));
    check("captured set slot $hotbar decode", [0x7a, 9 + $hotbar, $hotbar, 0], [$pk->windowid, $pk->slot, $pk->hotbarSlot, $pk->item->id]);
    check("captured set slot $hotbar encode", $frame, LegacyFraming::encode($pk, Axiom::for(45)));
}
$frame = hex("8ea8 0000000000000000 0000 0000 0000 0000");
$armor = LegacyFraming::decode($frame, Axiom::for(45));
check("captured armor decode", [0, [0, 0, 0, 0]], [$armor->eid, array_map(fn(ItemStack $item) => $item->id, $armor->slots)]);
check("captured armor encode", $frame, LegacyFraming::encode($armor, Axiom::for(45)));
rejects("chunk radius is unknown in 41", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8ec8 00000008"), $v41));

//items inside the new packets follow the NBT length of each protocol
foreach([41 => "0002", 45 => "0200"] as $protocol => $nbtLength){
    $codecs = Axiom::for($protocol);
    $slot = hex("8eb7 00 ffff 0003 0001 40 0005 $nbtLength 6162");
    $pk = LegacyFraming::decode($slot, $codecs);
    check("v$protocol set slot with item", [0, 65535, 3, ["id" => 1, "count" => 64, "damage" => 5, "nbt" => "ab"]], [$pk->windowid, $pk->slot, $pk->hotbarSlot, get_object_vars($pk->item)]);
    check("v$protocol set slot with item encode", $slot, LegacyFraming::encode($pk, $codecs));
    $worn = hex("8ea8 0000000000000007 0136 01 0000 $nbtLength 6162 0000 0000 013d 01 0000 0000");
    $pk = LegacyFraming::decode($worn, $codecs);
    check("v$protocol armor with items", [7, [310, 0, 0, 317]], [$pk->eid, array_map(fn(ItemStack $item) => $item->id, $pk->slots)]);
    check("v$protocol armor with items encode", $worn, LegacyFraming::encode($pk, $codecs));
    rejects("v$protocol armor needs four slots", \InvalidArgumentException::class, function() use ($pk, $codecs) : void{
        array_pop($pk->slots);
        LegacyFraming::encode($pk, $codecs);
    });
}

//protocol 45 (PocketMine-MP 05530bedc) inherits the packets from 41//other players (PocketMine-MP 05530bedc): metadata values are little endian
$uuid = hex("00112233445566778899aabbccddeeff");
$addPlayer = hex("8e 96") . $uuid . hex("0003") . "Bob" . hex("0000000000000007")
    . hex("3f800000 40800000 c0000000 00000000 00000000 00000000 42b40000 42b40000 41200000") . hex("0000")
    . hex("00 0a  21 2c01  82 0300") . "Bob" . hex("03 01  7f");
$pk = LegacyFraming::decode($addPlayer, $v41);
check("add player decode", [$uuid, "Bob", 7, 1.0, 4.0, -2.0, 90.0, 90.0, 10.0, 0],
    [$pk->uuid, $pk->username, $pk->eid, $pk->x, $pk->y, $pk->z, $pk->yaw, $pk->headYaw, $pk->pitch, $pk->item->id]);
check("add player metadata", [[0, 0, 10], [1, 1, 300], [2, 4, "Bob"], [3, 0, 1]],
    array_map(fn($p) => [$p->index, $p->type, $p->value], $pk->metadata->properties));
check("add player encode", $addPlayer, LegacyFraming::encode($pk, $v41));
$metadata = hex("8e ad 0000000000000007  00 02  22 2c01  43 01000000  64 0000803f  a5 0100 40 ffff  c6 01000000 02000000 feffffff  7f");
$pk = LegacyFraming::decode($metadata, $v41);
check("metadata of every type", [[0, 0, 2], [2, 1, 300], [3, 2, 1], [4, 3, 1.0], [5, 5, [1, 64, -1]], [6, 6, [1, 2, -2]]],
    array_map(fn($p) => [$p->index, $p->type, $p->value], $pk->metadata->properties));
check("metadata encode", $metadata, LegacyFraming::encode($pk, $v41));
rejects("unknown metadata type", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e ad 0000000000000007 e0 00 7f"), $v41));
rejects("metadata without end", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e ad 0000000000000007 00 02"), $v41));

$remove = hex("8e 97 0000000000000007") . $uuid;
check("remove player", $remove, LegacyFraming::encode(LegacyFraming::decode($remove, $v41), $v41));
$listAdd = hex("8e c3 00 00000001") . $uuid . hex("0000000000000007 0003") . "Bob" . hex("000f") . "Standard_Custom" . hex("2000") . str_repeat("\x7f", 8192);
$pk = LegacyFraming::decode($listAdd, $v41);
check("player list add", [0, "Bob", "Standard_Custom", 8192], [$pk->type, $pk->entries[0]->username, $pk->entries[0]->skinName, strlen($pk->entries[0]->skin)]);
check("player list add encode", $listAdd, LegacyFraming::encode($pk, $v41));
$listRemove = hex("8e c3 01 00000002") . $uuid . $uuid;
$pk = LegacyFraming::decode($listRemove, $v41);
check("player list remove", [1, [$uuid, $uuid]], [$pk->type, $pk->entries]);
check("player list remove encode", $listRemove, LegacyFraming::encode($pk, $v41));
$moves = hex("8e 9c 00000001 0000000000000007 3f800000 40b40000 c0000000 42b40000 42340000 c1f00000");
$pk = LegacyFraming::decode($moves, $v41);
check("move entity", [7, 1.0, 5.625, -2.0, 90.0, 45.0, -30.0], array_values(get_object_vars($pk->entities[0])));
check("move entity encode", $moves, LegacyFraming::encode($pk, $v41));

//protocol 45 (PocketMine-MP 05530bedc) inherits the packets from 41
$v45 = Axiom::for(45);
$ids45 = array_keys($v45->getCodecs());
sort($ids45);
//45 adds RequestChunkRadius
check("v45 registry ids", [...$ids, 0xc8], $ids45);
check("v45 protocol", 45, $v45->getProtocolVersion());
$login45Body = substr_replace($loginBody, hex("0000002d 0000002d"), 7, 8);
$login45 = LegacyFraming::decode(batchPayload(block(hex("8e 8f") . $login45Body)), $v45)->packets[0];
check("v45 batched login", [45, 45, $skin], [$login45->protocol1, $login45->protocol2, $login45->skin]);
check("v45 login encode", hex("8e 8f") . $login45Body, LegacyFraming::encode($login45, $v45));

//block, item and drop packets (PocketMine-MP 05530bedc), layouts written by hand from the upstream encode/decode
foreach([41 => "0002", 45 => "0200"] as $protocol => $nbtLength){
    $codecs = Axiom::for($protocol);
    $item = "0001 40 0005 $nbtLength 6162";
    $stone = ["id" => 1, "count" => 64, "damage" => 5, "nbt" => "ab"];

    $pk = LegacyFraming::decode(hex("8e 99 0000000000000007"), $codecs);
    check("v$protocol remove entity", 7, $pk->eid);
    check("v$protocol remove entity encode", hex("8e 99 0000000000000007"), LegacyFraming::encode($pk, $codecs));

    $frame = hex("8e 9b 0000000000000005 0000000000000007");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol take item", [5, 7], [$pk->target, $pk->eid]);
    check("v$protocol take item encode", $frame, LegacyFraming::encode($pk, $codecs));

    //x, z, y, block ID, metadata, flags: the last byte is flags << 4 | metadata
    $frame = hex("8e 9f 00000002 00000005 00000007 03 01 30 ffffffff fffffffe 7f c6 85");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol update block", [[5, 7, 3, 1, 0, 3], [-1, -2, 127, 198, 5, 8]], $pk->records);
    check("v$protocol update block encode", $frame, LegacyFraming::encode($pk, $codecs));
    check("v$protocol update block none", hex("8e 9f 00000000"), LegacyFraming::encode(LegacyFraming::decode(hex("8e 9f 00000000"), $codecs), $codecs));

    $frame = hex("8e 9a 0000000000000009 $item 3f800000 42810000 c0000000 00000000 3e800000 00000000");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol add item entity", [9, $stone, 1.0, 64.5, -2.0, 0.0, 0.25, 0.0], [$pk->eid, get_object_vars($pk->item), $pk->x, $pk->y, $pk->z, $pk->speedX, $pk->speedY, $pk->speedZ]);
    check("v$protocol add item entity encode", $frame, LegacyFraming::encode($pk, $codecs));

    $frame = hex("8e a7 0000000000000000 $item 0a 03");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol mob equipment", [0, $stone, 10, 3], [$pk->eid, get_object_vars($pk->item), $pk->slot, $pk->selectedSlot]);
    check("v$protocol mob equipment encode", $frame, LegacyFraming::encode($pk, $codecs));

    $frame = hex("8e b4 00 $item");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol drop item", [0, $stone], [$pk->type, get_object_vars($pk->item)]);
    check("v$protocol drop item encode", $frame, LegacyFraming::encode($pk, $codecs));

    //placing on a block, then using the item in the air (face 0xff)
    foreach(["place" => [hex("8e aa 00000005 00000040 fffffff9 01 3f000000 3f800000 3f000000 41000000 42800000 c0e00000 $item"), [5, 64, -7, 1, 0.5, 1.0, 0.5, 8.0, 64.0, -7.0]],
        "air" => [hex("8e aa 00000000 00000000 00000000 ff 00000000 00000000 00000000 00000000 00000000 00000000 0000"), [0, 0, 0, 255, 0.0, 0.0, 0.0, 0.0, 0.0, 0.0]]] as $name => [$frame, $expected]){
        $pk = LegacyFraming::decode($frame, $codecs);
        check("v$protocol use item $name", $expected, [$pk->x, $pk->y, $pk->z, $pk->face, $pk->fx, $pk->fy, $pk->fz, $pk->posX, $pk->posY, $pk->posZ]);
        check("v$protocol use item $name encode", $frame, LegacyFraming::encode($pk, $codecs));
    }
    rejects("v$protocol use item cut short", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e aa 00000005 00000040"), $codecs));
}

//attacking and being hurt (PocketMine-MP 05530bedc)
foreach([41, 45] as $protocol){
    $codecs = Axiom::for($protocol);
    $frame = hex("8e a9 02 0000000000000007");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol interact", [2, 7], [$pk->action, $pk->target]);
    check("v$protocol interact encode", $frame, LegacyFraming::encode($pk, $codecs));
    $frame = hex("8e a4 0000000000000000 02");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol entity event", [0, 2], [$pk->eid, $pk->event]);
    check("v$protocol entity event encode", $frame, LegacyFraming::encode($pk, $codecs));
    rejects("v$protocol interact cut short", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e a9 02 00"), $codecs));
}
//a mob (PocketMine-MP 05530bedc): zombie 32, metadata flags and air, one link
foreach([41, 45] as $protocol){
    $codecs = Axiom::for($protocol);
    $frame = hex("8e 98 0000000000000009 00000020 3f800000 42810000 c0000000 00000000 3e800000 00000000 42b40000 41200000  00 0a  21 2c01  7f  0001 0000000000000009 0000000000000003 01");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol add entity", [9, 32, 1.0, 64.5, -2.0, 0.0, 0.25, 0.0, 90.0, 10.0, [[0, 0, 10], [1, 1, 300]], [[9, 3, 1]]],
        [$pk->eid, $pk->type, $pk->x, $pk->y, $pk->z, $pk->speedX, $pk->speedY, $pk->speedZ, $pk->yaw, $pk->pitch, array_map(fn($p) => [$p->index, $p->type, $p->value], $pk->metadata->properties), $pk->links]);
    check("v$protocol add entity encode", $frame, LegacyFraming::encode($pk, $codecs));
}
//chests: a window opens at a position and closes by its ID
foreach([41, 45] as $protocol){
    $codecs = Axiom::for($protocol);
    $frame = hex("8e b5 02 00 001b 00000005 00000040 fffffff9");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol container open", [2, 0, 27, 5, 64, -7], [$pk->windowid, $pk->type, $pk->slots, $pk->x, $pk->y, $pk->z]);
    check("v$protocol container open encode", $frame, LegacyFraming::encode($pk, $codecs));
    $frame = hex("8e b6 02");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol container close", 2, $pk->windowid);
    check("v$protocol container close encode", $frame, LegacyFraming::encode($pk, $codecs));
}
//recipes and crafting (PocketMine-MP 05530bedc): the entries are wrapped by type and length
foreach([41 => "0000", 45 => "0000"] as $protocol => $noNbt){
    $codecs = Axiom::for($protocol);
    $uuid = "0102030405060708090a0b0c0d0e0f10";
    $log = hex("0011 01 ffff $noNbt");
    $coal = hex("0107 01 0000 $noNbt");
    $planks = hex("0005 04 0000 $noNbt");
    $shapeless = hex("00000002") . $log . $coal . hex("00000001") . $planks . hex($uuid);
    $shaped = hex("00000002 00000001") . $log . $coal . hex("00000001") . $planks . hex($uuid);
    $furnace = hex("00000004") . $planks;
    $furnaceData = hex("00110003") . $planks;
    $entry = fn(int $type, string $body) => pack("N", $type) . pack("N", strlen($body)) . $body;
    $frame = hex("8e ba 00000004") . $entry(0, $shapeless) . $entry(1, $shaped) . $entry(2, $furnace) . $entry(3, $furnaceData) . hex("01");
    $pk = LegacyFraming::decode($frame, $codecs);
    check("v$protocol crafting data entries", 4, count($pk->entries));
    check("v$protocol shapeless recipe", [[17, 263], 5, 4, hex($uuid)], [array_map(fn(ItemStack $i) => $i->id, $pk->entries[0]->ingredients), $pk->entries[0]->results[0]->id, $pk->entries[0]->results[0]->count, $pk->entries[0]->uuid]);
    check("v$protocol wildcard damage", -1, $pk->entries[0]->ingredients[0]->damage);
    check("v$protocol shaped recipe", [2, 1, 2], [$pk->entries[1]->width, $pk->entries[1]->height, count($pk->entries[1]->ingredients)]);
    check("v$protocol furnace recipe", [4, null, 5], [$pk->entries[2]->input, $pk->entries[2]->damage, $pk->entries[2]->result->id]);
    check("v$protocol furnace recipe with damage", [17, 3], [$pk->entries[3]->input, $pk->entries[3]->damage]);
    check("v$protocol crafting data clean flag", true, $pk->cleanRecipes);
    check("v$protocol crafting data encode", $frame, LegacyFraming::encode($pk, $codecs));
    rejects("v$protocol unknown recipe type", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e ba 00000001") . $entry(9, "") . hex("00"), $codecs));
    rejects("v$protocol absurd recipe count", DataDecodeException::class, fn() => LegacyFraming::decode(hex("8e ba 7fffffff"), $codecs));

    $event = hex("8e bb 02 00000001") . hex($uuid) . hex("00000002") . $log . $coal . hex("00000001") . $planks;
    $pk = LegacyFraming::decode($event, $codecs);
    check("v$protocol crafting event", [2, 1, hex($uuid), [17, 263], [5]], [$pk->windowId, $pk->type, $pk->id, array_map(fn(ItemStack $i) => $i->id, $pk->input), array_map(fn(ItemStack $i) => $i->id, $pk->output)]);
    check("v$protocol crafting event encode", $event, LegacyFraming::encode($pk, $codecs));

    $data = hex("8e b8 02 0001 00c8");
    $pk = LegacyFraming::decode($data, $codecs);
    check("v$protocol container data", [2, 1, 200], [$pk->windowid, $pk->property, $pk->value]);
    check("v$protocol container data encode", $data, LegacyFraming::encode($pk, $codecs));
}
echo "protocol 41/45 golden: $passed passed, $failed failed\n";
exit($failed === 0 ? 0 : 1);
