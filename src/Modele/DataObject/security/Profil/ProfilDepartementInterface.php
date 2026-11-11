<?php

namespace WebApp\Modele\DataObject\security\Profil;

interface ProfilDepartementInterface extends ProfilInterface
{
    function hasDepartement(array $departement) : bool;
}