<?php

namespace WebApp\Controlleur;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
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

    #[GetMapping("/hub/utilisateurs/profil")]
    #[Is_Granted([Role::AdminSystem])]
    #[RequireStates([EtatUtilisateur::ACTIF])]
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

    #[GetMapping("/administrateur/utilisateur/suspendre")]
    #[Is_Granted([Role::AdminSystem])]
    #[RequireStates([EtatUtilisateur::ACTIF])]
    public function suspendre(){
        $id = $_GET["id"] ?? '';
        try {
            (new AuthRepository())->updateState($id, EtatUtilisateur::SUSPENDU);
        }catch (\Exception $exception){
        }
        $this->redirect("hub", "utilisateurs/profil", ["id" => $id]);

    }

    #[GetMapping("/administrateur/utilisateur/reactiver")]
    #[Is_Granted([Role::AdminSystem])]
    #[RequireStates([EtatUtilisateur::ACTIF])]
    public function reactiver(){
        $id = $_GET["id"] ?? '';
        try {
            (new AuthRepository())->updateState($id, EtatUtilisateur::ACTIF);
        }catch (\Exception $exception){}

        $this->redirect("hub", "utilisateurs/profil", ["id" => $id]);

    }

    #[GetMapping("/hub/utilisateurs")]
    #[Is_Granted([Role::AdminSystem])]
    #[RequireStates([EtatUtilisateur::ACTIF])]
    public function gestionUtilisateur(): void
    {
        $pageActuelle = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        if ($pageActuelle < 1) {
            $pageActuelle = 1;
        }

        $parPage = $_GET["parPage"] ?? 10;
        try {
            $id = Session::getInstance()->getFromUser("id");
            $utilisateurs = UtilisateurRepository::getPage($pageActuelle, $id, $parPage);
            $totalUtilisateurs = UtilisateurRepository::getTotalUtilisateurs();
            $totalPages = ceil($totalUtilisateurs / $parPage);

            self::afficherVue('Administrateur/gestionUtilisateur.php', [
                'titre' => 'Liste des utilisateurs',
                'utilisateurs' => $utilisateurs,
                'pageActuelle' => $pageActuelle,
                'totalPages' => $totalPages
            ]);
        }catch (DataNotFoundException|\Exception $exception){
            $this->redirect("hub", "index");
        }
    }
}