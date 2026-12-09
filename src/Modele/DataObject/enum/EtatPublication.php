<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatPublication : string
{
	case OUVERT = "ouvert";
	case FERME = "ferme";
	case CLOTURE = "cloture";
}
