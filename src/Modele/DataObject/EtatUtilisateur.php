<?php

namespace WebApp\Modele\DataObject;

enum EtatUtilisateur
{
    case REVISION;
    case INVITE;
    case CONNECTE;
    case DECONNECTE;
    case ARCHIVE;
    case SUSPENDU;
}