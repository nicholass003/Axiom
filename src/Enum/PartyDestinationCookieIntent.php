<?php

declare(strict_types=1);

namespace Nicholass003\Axiom\Enum;

enum PartyDestinationCookieIntent : string{

    case UNKNOWN = "";
    case NOTIFY = "notify";
    case OPT_IN = "optin";
    case OPT_OUT = "optout";

    public static function safe(string $value) : self{
        return self::tryFrom(strtolower($value)) ?? self::UNKNOWN;
    }
}
