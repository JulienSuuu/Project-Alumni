<?php

namespace WebApp\Attributes\routeur;

use WebApp\Modele\DataObject\enum\EtatUtilisateur;

/**
 * Attribut spécifiant qu'une route est limité seulement à un actif
 */
#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS)]
readonly class RequireActif extends RequireStates
{
 public function __construct()
 {
     parent::__construct([EtatUtilisateur::ACTIF]);
 }
}