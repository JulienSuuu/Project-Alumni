<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatPublication: string
{
    case OUVERT = 'actif';
    case FERME = 'archivé';
    case CLOTURE = 'expiré';
}