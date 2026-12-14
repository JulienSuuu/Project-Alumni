<?php

namespace WebApp\Modele\DataObject\enum;

enum TypeOffre: string
{
    case STAGE = 'stage';
    case ALTERNANCE = 'alternance';
    case EMPLOI = 'emploi';

    public function label(): string
    {
        return match ($this) {
            self::STAGE      => 'Stage',
            self::ALTERNANCE => 'Alternance',
            self::EMPLOI     => 'Emploi',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function forSelect(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }
        return $options;
    }
}