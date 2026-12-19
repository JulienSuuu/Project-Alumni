<?php

namespace WebApp\Modele\DataObject\ValueObject;

use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;

readonly class UserListResultat
{
    /**
     * @param UtilisateurData[] $utilisateurs
     * @param array<string, mixed> $filters Filtres de recherche classique (ex. ['recherche' => '...'])
     * @param array<string, array<string, mixed>> $whereCriteria Critères structurés where[op][key]
     */
    private function __construct(
        public string $view,
        public string $title,
        public array $utilisateurs,
        public int $totalUtilisateurs,
        public int $pageActuelle,
        public int $parPage,
        public int $totalPages,
        public array $filters,
        public array $whereCriteria,
        public mixed $fallback,
        public mixed $button,
    ) {}

    /**
     * @param UtilisateurData[] $utilisateurs
     * @param array<string, mixed> $filters
     * @param array<string, array<string, mixed>> $whereCriteria
     */
    public static function create(
        string $view,
        string $title,
        array $utilisateurs,
        int $totalUtilisateurs,
        int $pageActuelle,
        int $parPage,
        int $totalPages,
        array $filters,
        array $whereCriteria,
        mixed $fallback,
        mixed $button,
    ): self {
        return new self(
            $view,
            $title,
            $utilisateurs,
            $totalUtilisateurs,
            $pageActuelle,
            $parPage,
            $totalPages,
            $filters,
            $whereCriteria,
            $fallback,
            $button,
        );
    }
}