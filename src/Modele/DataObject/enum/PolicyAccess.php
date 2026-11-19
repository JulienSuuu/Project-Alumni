<?php

namespace WebApp\Modele\DataObject\enum;

use WebApp\Modele\DataObject\enum\base\Access;

enum PolicyAccess : string implements Access
{
    case AUTORISE = "Autorisé";
    case REFUSE = "refusé";
    case NONSUPPORTE = "non supporté";

    function getMessage(): string
    {
        return match ($this) {
            self::AUTORISE => "Accès autorisé",
            self::REFUSE => "Accès non autorisé",
            self::NONSUPPORTE => "cette politique s'abstient",
            default => ""
        };
    }
}
