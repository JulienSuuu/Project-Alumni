<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatUtilisateur : string
{
    case ATTENTE = "attente";
    case INVITE = "invité";
    case ACTIF = "actif";
    case INACTIF = "inactif";
    case ARCHIVE = "archivé";
    case SUSPENDU = "suspendu";

    public function label() : ?string
    {
        return match ($this) {
            self::INVITE => 'Invité',
            self::ACTIF => 'Actif',
            self::INACTIF => 'Inactif',
            self::ARCHIVE => 'Archivé',
            self::SUSPENDU => 'Suspendu',
            default => null
        };
    }

    /**
     * @return array<string, string>
     */
    public static function forSelect() : array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $label = $case->label();
            if(is_null($label)) {continue;}
            $options[$case->value] = $label;
        }

        return $options;
    }
}