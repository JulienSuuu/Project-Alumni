<?php

namespace WebApp\Modele\DataObject\enum;

enum TypeOffre: string
{
    case STAGE = 'Stage';
    case ALTERNANCE = 'Alternance';
    case EMPLOI = 'Emploi';

    /**
     * @return array<string, string>
     */
    public static function forSelect(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->value;
        }
        return $options;
    }
}