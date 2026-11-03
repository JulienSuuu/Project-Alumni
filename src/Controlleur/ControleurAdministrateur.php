<?php

namespace WebApp\Controlleur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;
use WebApp\Services\UrlService;
use WebApp\Services\UtilisateurRepositoryService;

class ControleurAdministrateur extends Controleur
{
    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    public function afficherCompteUtilisateur(): void
    {
        $id = $_GET["id"] ?? '';
        try {
            $role = UtilisateurRepository::findRole($id);
            $utilisateur = UtilisateurRepositoryService::getRepositoryByRole($role)->findByPrimaryKey($id);
            self::afficherVue('Administrateur/affichageCompteUtilisateur.php',[
                'titre' => 'Compte d\'utilisateur',
                'profil' => $utilisateur
            ]);
        }catch (\Exception $exception){

        }
    }

    public function suspendre(){
        $id = $_GET["id"] ?? '';
        try {
            (new AuthRepository())->updateState($id, EtatUtilisateur::SUSPENDU);
            header("Location: " . UrlService::generateUrl("hub", "utilisateurs/profil", ["id" => $id]));
        }catch (\Exception $exception){}
    }

    public function reactiver(){
        $id = $_GET["id"] ?? '';
        try {
            (new AuthRepository())->updateState($id, EtatUtilisateur::ACTIF);
            header("Location: " . UrlService::generateUrl("hub", "utilisateurs/profil", ["id" => $id]));
        }catch (\Exception $exception){}
    }

    public function gestionUtilisateur(): void
    {


        $pageActuelle = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($pageActuelle < 1) {
            $pageActuelle = 1;
        }

        $parPage = 10;

        $utilisateurs = UtilisateurRepository::getPage($pageActuelle, $_SESSION['utilisateur']['id'],$parPage);

        $totalUtilisateurs = UtilisateurRepository::getTotalUtilisateurs();
        $totalPages = ceil($totalUtilisateurs / $parPage);

        self::afficherVue('Administrateur/gestionUtilisateur.php', [
            'titre' => 'Liste des utilisateurs',
            'utilisateurs' => $utilisateurs,
            'pageActuelle' => $pageActuelle,
            'totalPages' => $totalPages
        ]);
    }
}