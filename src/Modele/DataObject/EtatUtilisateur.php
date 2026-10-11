<?php

namespace WebApp\Modele\DataObject;

enum EtatUtilisateur : string
{
    case REVISION = "en revision";
    case INVITE = "invité";
    case CONNECTE = "connecté";
    case DECONNECTE = "deconnecté";
    case ARCHIVE = "archivé";
    case SUSPENDU = "suspendu";
}