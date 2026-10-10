<?php

namespace WebApp\Modele\DataObject;

enum Role : string
{
 case AdminSystem = "ROLE_ADMIN_SYSTEM";
 case Alumni = "ROLE_ALUMNI";
 case Departement = "ROLE_DEPARTEMENT";
 case PREA = "ROLE_PREA";
}