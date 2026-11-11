<?php

namespace WebApp\Controlleur;

use Exception;
use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\DataNotFoundException;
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
    private ControleurErreur $controleurErreur;

    public function __construct(
        private UtilisateurService $service,
        private ProfilFactory $factory,
        private ProfilUpdateManager $manager
    )
    {
        $this->controleurErreur = new ControleurErreur("layout.php");
    }

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/hub/utilisateur/profil/modifier")]
    public function afficherModifierProfil(){
        $id = $_GET['id'] ?? '';
        $oldData = Session::getInstance()->getOrNull("data_profil_modification");
        try {
            $user = $this->service->getUtilisateurById($id);
            if(is_null($oldData)) $oldData = $user->getData();
            $target = $this->factory->createFromUser($user);
            $me = $this->service->getUtilisateurById(Session::getInstance()->getOrNullFromUser('id'));

            $access= $this->manager->execute($me, $target);

            if(!$access){
                $this->redirect('hub', '/utilisateur/profil', ['id'=>$id]);
            }
        }
        catch (DataNotFoundException $e) {
            $this->redirect('hub', '/utilisateur/profil', ['id'=>$id]);
        }
        catch (Exception $e){
            $this->redirectToHomePage();
        }

        Session::getInstance()->unset("data_profil_modification");

        $this->afficherVue('chemin', ['data'=> $oldData] ); //A MODIF
    }


    #[PostMapping("/hub/utilisateur/profil/modifier")]
    public function modifierProfil()
    {
        $id = $_POST['id'] ?? '';
        /* il faut récupèrer toutes les données du formulaire de modification et faire en sorte de créer un nouveau utilisateur sleon le role
         * ensuite l'update via le service
         * $data = []
         * */

        try {
            $user=$this->service->getUtilisateurById($id);
            $this->service->updateUtilisateur($user);
            Session::getInstance()->flash_success('Votre modification à bien été prise en compte !');
            $this->redirect('hub', '/utilisateur/profil', ['id'=>$id]);
        }
        catch (Exception $e) {
            Session::getInstance()->flash_error($e->getMessage());
            //Session::getInstance()->set('data_profil_modification', $data);
            $this->redirect('hub', '/utilisateur/profil/modifier', ['id'=>$id]);
        }
    }
}