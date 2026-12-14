<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatPublication : string
{
	case OUVERT = "actif";
	case FERME = "expiré";
	case CLOTURE = "archivé";
}

