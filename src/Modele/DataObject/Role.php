<?php

namespace WebApp\Modele\DataObject;

enum Role : string
{
 case AdminSystem = "ROLE_ADMIN_SYSTEM";
 case Alumni = "ROLE_ALUMNI";
 case Departement = "ROLE_DEPARTEMENT";
 case PREA = "ROLE_PREA";

    /**
     * @param array $array
     * @return Role[]
     */
 static function fromArray(array $array) : array
 {
     /**
      * @var Role[] $roles
      */
     $roles = [];

     foreach ($array as $role) {
         $temp = Role::tryFrom($role);
         if($temp !== null){
             $roles[] = $temp;
         }
     }

     return $roles;
 }
}