<?php

namespace WebApp\Modele\DataObject\ValueObject;

use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\utilisateur\extension\EvenementData;

class EventListResultat
{
    /**
     * @param EvenementData[] $evenements
     * @param array<string, array<string, mixed>> $whereCriteria Critères structurés where[op][key]
     */
    private function __construct(
        public string $view,
        public string $title,
        public array $evenements,
        public int $totalEvenements,
        public int $pageActuelle,
        public int $parPage,
        public int $totalPages,
        public array $whereCriteria,
        public mixed $fallback,
        public mixed $button,
    ) {}

    /**
     * @param EvenementData[] $evenements
     * @param array<string, array<string, mixed>> $whereCriteria
     */
    public static function create(
        string $view,
        string $title,
        array $evenements,
        int $totalEvenements,
        int $pageActuelle,
        int $parPage,
        int $totalPages,
        array $whereCriteria,
        mixed $fallback,
        mixed $button,
    ): self {
        return new self(
            $view,
            $title,
            $evenements,
            $totalEvenements,
            $pageActuelle,
            $parPage,
            $totalPages,
            $whereCriteria,
            $fallback,
            $button,
        );
    }
}