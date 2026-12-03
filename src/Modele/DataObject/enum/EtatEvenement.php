<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatEvenement : string
{
    case OUVERT = "ouvert";
    case EXPIRE = "expiré";
    case ARCHIVER = "archiver";
}