<?php

namespace WebApp\Modele\DataObject\security\Profil;

interface ProfilDepartementInterface
{
    function hasDepartement(string $departement) : bool;
}