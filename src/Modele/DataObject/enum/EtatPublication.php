<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatPublication : string
{
	case ACTIF = "actif";
	case EXPIRE = "expiré";
	case ARCHIVE = "archivé";
}
