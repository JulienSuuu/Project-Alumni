<?php

namespace WebApp\Modele\DataObject\enum;

enum Role : string
{
    case AdminSystem = "ROLE_ADMIN_SYSTEM";
    case Alumni = "ROLE_ALUMNI";
    case Departement = "ROLE_DEPARTEMENT";
    case PREA = "ROLE_PREA";

    /**
     * @param array<int|string, mixed> $array
     * @return Role[]
     */
    public static function fromArray(array $array) : array
    {
        /** @var Role[] $roles */
        $roles = [];
        foreach ($array as $role) {
            if ($role instanceof self) {
                $roles[] = $role;
                continue;
            }

            if (is_string($role)) {
                $temp = self::tryFrom($role);
                if ($temp !== null) {
                    $roles[] = $temp;
                }
            }
        }

        return $roles;
    }

    public function label() : string
    {
        return match ($this) {
            self::AdminSystem => 'Administrateur',
            self::Alumni      => 'Alumni',
            self::Departement => 'Département',
            self::PREA        => 'Préa',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function forSelect() : array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    public static function forPrea() : array {
        return [
            Role::Alumni->value => Role::Alumni->label(),
            Role::Departement->value => Role::Departement->label(),
        ];
    }
}