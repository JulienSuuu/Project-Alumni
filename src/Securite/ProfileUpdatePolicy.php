<?php

namespace WebApp\Securite;

use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\Permission;
use WebApp\Modele\DataObject\enum\PolicyAccess;
use WebApp\Modele\DataObject\security\dto\ProfileDto;
use WebApp\Modele\DataObject\security\PolicyDto;

class ProfileUpdatePolicy extends AbstractPolicy
{

    /**
    @template_extends AbstractPolicy<ProfilDto>
     */

    /**
    @var ProfilDto $subject
     */
    protected function evaluate(Utilisateur $utilisateur, Permission $permission, PolicyDto $subject): PolicyAccess
    {
        $user = Session::getInstance()->getOrNullFromUser('id');

        if($subject->hasId($user)){
            return PolicyAccess::AUTORISE;
        }
        if(strcmp($utilisateur->hasRole("ROLE_DEPARTEMENT"))==0){
            if($subject->hasDepartement()){}
        }
        else if($utilisateur->hasRole("ROLE_PREA")){
            return PolicyAccess::AUTORISE;
        }
        return PolicyAccess::REFUSE;
    }

    function supports(Permission $permission, PolicyDto $subject): bool
    {
        return true;
    }
}