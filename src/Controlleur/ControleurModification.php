<?php

namespace WebApp\Controlleur;

use Exception;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Factory\ProfilFactory;
use WebApp\Lib\Session;
use WebApp\Manager\ProfilUpdateManager;
use WebApp\Modele\DataObject\enum\Permission;
use WebApp\Modele\DataObject\enum\PolicyAccess;
use WebApp\Modele\DataObject\security\Profil\ProfileDto;
use WebApp\Modele\Repository\base\JoinableRepository;
use WebApp\Securite\ProfileUpdatePolicy;
use WebApp\Services\UtilisateurService;

#[All_Is_Granted]
#[RequireActif]
class ControleurModification extends Controleur
{


    public function __construct(private UtilisateurService $service, private ProfilFactory $factory, private ProfilUpdateManager $manager )
    {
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
        $dto=$this->factory->createFromUser($user);
        $me=$this->service->getUtilisateurById(Session::getInstance()->getOrNullFromUser('id'));
        if(is_null($me)){
            $this->redirectToHomePage();
        }
        $acces=$this->manager->execute($user, $dto);
        if($acces == false){
            $this->redirect('hub', '/utilisateur/profil', ['id'=>$id]);
        }
        $this->afficherVue('chemin', 'utilisateur/formulaireModification.php'); //A MODIF
    }


    #[PostMapping("/hub/utilisateur/profil/modifier")]
    public function modifierProfil()
    {
        try {
            $id = $_GET['id'];
            $user=$this->service->getUtilisateurById($id);
            $this->service->updateUtilisateur($user);
        } catch (Exception $e) {
            Session::getInstance()->flash_error($e->getMessage());
            $this->redirect('hub', '/utilisateur/profil', ['id'=>$id]);
        }
        Session::getInstance()->flash_success('Votre modification à bien été prise en compte !');

    }
}