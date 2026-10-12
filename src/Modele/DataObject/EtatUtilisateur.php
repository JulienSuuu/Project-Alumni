<?php

namespace WebApp\Modele\DataObject;

enum EtatUtilisateur : string
{
    case ATTENTE = "attente";
    case REVISION = "en revision";
    case INVITE = "invité";
    case ACTIF = "actif";
    case INACTIF = "inactif";
    case ARCHIVE = "archive";
    case SUSPENDU = "suspendu";




}