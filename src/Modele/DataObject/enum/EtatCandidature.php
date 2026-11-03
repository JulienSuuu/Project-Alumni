<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatCandidature :string
{
  case ATTENTE = 'en attente';
  case REFUSE = 'refusée';
  case ACCEPTE = 'acceptée';
  case Doublon = 'doublon';
}
