<?php

namespace WebApp\Modele\DataObject\enum;

enum Role : string
{
 case AdminSystem = "ROLE_ADMIN_SYSTEM";
 case Alumni = "ROLE_ALUMNI";
 case Departement = "ROLE_DEPARTEMENT";
 case PREA = "ROLE_PREA";
 case GUEST = "ROLE_GUEST";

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
         if ($role instanceof self) {
             $roles[] = $role;
             continue;
         }

         $temp = Role::tryFrom($role);
         if($temp !== null){
             $roles[] = $temp;
         }
     }

     return $roles;
 }
}