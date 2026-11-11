<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Permission;
use WebApp\Modele\DataObject\enum\PolicyAccess;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\dto\ProfileDto;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
use WebApp\Modele\Repository\utilisateur\UtilisateurRepository;
use WebApp\Securite\Policy;
use WebApp\Securite\ProfileUpdatePolicy;
use WebApp\Services\UtilisateurService;
#[All_Is_Granted]
#[RequireActif]
class ControleurModification extends Controleur
{


    public function __construct(private UtilisateurService $service)
    {
        $this->service = New UtilisateurService();
    }

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/hub/utilisateur/profil/modifier")]
    public function afficherModifierProfil(){
        $id = $_GET['id'];
        $perm=Permission::UPDATE;
        $user = $this->service->getUtilisateurById($id);
        $dto=ProfileDto::createFromUser($user);
        $me=$this->service->getUtilisateurById(Session::getInstance()->getOrNullFromUser('id'));
        if(is_null($me)){
            $this->redirectToHomePage();
        }
        $acces=(new ProfileUpdatePolicy())->can($me, $perm,$dto);
        if($acces!=PolicyAccess::AUTORISE){
            $this->redirect('hub', '/utilisateur/profil', ['id'=>$id]);
        }
        $this->afficherVue('chemin', 'utilisateur/formulaireModification.php'); //A MODIF
    }


    #[PostMapping("/hub/utilisateur/profil/modifier")]
    public function modifierProfil(){
        try {} catch (Exception $e){
            Session::getInstance()->flash_error($e->getMessage())
 $this->redirect(...);

        Session::getInstance()->flash_success('Votre modification à bien été prise en compte !');

    }
}