<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatUtilisateur : string
{
    case ATTENTE = "attente";
    case INVITE = "invité";
    case ACTIF = "actif";
    case INACTIF = "inactif";
    case ARCHIVE = "archive";
    case SUSPENDU = "suspendu";
}