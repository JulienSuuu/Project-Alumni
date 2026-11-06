<?php

namespace WebApp\Attributes\routeur;

use WebApp\Modele\DataObject\enum\EtatUtilisateur;

#[\Attribute(\Attribute::TARGET_METHOD)]
readonly class RequireStates
{
    /**
     * @param EtatUtilisateur[] $etats
     */
    public function __construct(public array $etats)
    {
    }
}