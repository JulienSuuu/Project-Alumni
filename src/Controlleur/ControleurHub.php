<?php

namespace WebApp\Controlleur;

use WebApp\Services\UtilisateurRepositoryService;

class ControleurHub extends Controleur
{

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    function afficherIndex()
    {
        $this->afficherVue("hub.php");
    }


    function me(){
        try {
            $session = $_SESSION['utilisateur'];
            $role = $session['role'];
            $id = $session['id'];
            $profil = UtilisateurRepositoryService::getRepositoryByRole($role)->findByPrimaryKey($id);
            $this->afficherVue("profils/me.php", ['profil' => $profil, 'titre' => "Mon profil"]);
        }catch (\Exception $e){

        };
    }
}