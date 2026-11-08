<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;

class ControleurAlumni extends Controleur
{

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/hub/utilisateurs/profil")]
    #[Is_Granted([Role::Alumni])]
    #[RequireStates([EtatUtilisateur::ACTIF])]
    public function modifierProfil(){
        $id = $_GET['id'];
        (new AlumniRepository())->updateUser($_GET, $id);
        $this->redirect("hub", "utilisateurs/profil", ["id" => $id]);
    }
}