<?php

namespace WebApp\Attributes\routeur;

use WebApp\Modele\DataObject\enum\EtatUtilisateur;

/**
 * Attribut spécifiant qu'une route est limité à un ou plusieurs états valide
 * <p>Si l'attribut est spécifié sur une classe, il agit comme une valeur par défault</p>
 */
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS)]
readonly class RequireStates
{
    /**
     * @param EtatUtilisateur[] $etats
     */
    public function __construct(public array $etats)
    {
    }
}