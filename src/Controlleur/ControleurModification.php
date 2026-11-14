<?php

namespace WebApp\Controlleur;

use Exception;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Exceptions\InputException;
use WebApp\Factory\ProfilFactory;
use WebApp\Lib\Session;
use WebApp\Manager\ProfilUpdateManager;
use WebApp\Modele\DataObject\Form\ModificationUtilisateurForm;
use WebApp\Securite\ProfileUpdatePolicy;
use WebApp\Services\UtilisateurService;
use WebApp\Validator\FormValidator;

#[All_Is_Granted]
#[RequireActif]
class ControleurModification extends Controleur
{
    private ControleurErreur $controleurErreur;

    public function __construct(
        private UtilisateurService $service,
        private ProfilFactory $factory,
        private ProfilUpdateManager $manager,
        private FormValidator $validator
    )
    {
        $this->controleurErreur = new ControleurErreur("layout.php");
    }

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/hub/utilisateur/profil/modifier")]
    public function afficherModifierProfil(): void
    {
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

        $this->afficherVue('Administrateur/modifierCompteUtilisateur.php', ['oldData'=> $oldData] ); //Formulaire à créer dans la tâche UI
    }


    #[PostMapping("/hub/utilisateur/profil/modifier")]
    public function modifierProfil()
    {
        $id = $_POST['id'] ?? '';
        $data = [
            'id' => trim($_POST['id'] ?? ''),
            'nom' => trim($_POST['nom'] ?? ''),
            'prenom' => trim($_POST['prenom'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'numTel' => trim($_POST['numTel'] ?? ''),
            'photoProfil' => $_POST['photoProfil'] ?? ''
        ];
        try {
            if($id === ''){
                throw new InputException("Identifiant utilisateur manquant.");
            }

            $form = new ModificationUtilisateurForm();
            $form->email = $data['email'];

            $this->validator->validateWithException($form);

            $user = $this->service->getUtilisateurById($id);

            $target = $this->factory->createFromUser($user);
            $currentUserId = Session::getInstance()->getOrNullFromUser('id');
            $me = $this->service->getUtilisateurById($currentUserId);
            if(!$this->manager->execute($me, $target)){
                throw new ForbiddenException("Vous n'avez pas le droit de modifier ce profil.");
            }

            $user->updateDetails($data);
            $this->service->updateUtilisateur($user);
            Session::getInstance()->flash_success('Votre modification à bien été prise en compte !');
            $this->redirect('hub', '/utilisateur/profil', ['id'=>$id]);
        }
        catch (Exception $e) {
            Session::getInstance()->flash_error($e->getMessage());
            Session::getInstance()->set('data_profil_modification', $data);
            $this->redirect('hub', '/utilisateur/profil/modifier', ['id'=>$id]);
        }
    }
}