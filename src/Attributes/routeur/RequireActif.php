<?php

namespace WebApp\Attributes\routeur;

use WebApp\Modele\DataObject\enum\EtatUtilisateur;

#[\Attribute(\Attribute::TARGET_METHOD | \Attribute::TARGET_CLASS)]
readonly class RequireActif extends RequireStates
{
 public function __construct()
 {
     parent::__construct([EtatUtilisateur::ACTIF]);
 }
}