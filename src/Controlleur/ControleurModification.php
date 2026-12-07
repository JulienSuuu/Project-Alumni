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
use WebApp\Exceptions\ValidationException;
use WebApp\Factory\ProfilFactory;
use WebApp\Factory\UserModificationFormFactory;
use WebApp\Factory\ViewFactory;
use WebApp\Lib\Session;
use WebApp\Manager\ProfilUpdateManager;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationPhotoForm;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Services\AvatarService;
use WebApp\Services\utilisateur\UtilisateurService;
use WebApp\Validator\FormValidator;
use WebApp\Validator\Hydrator\FormHydrator;

#[All_Is_Granted]
#[RequireActif]
class ControleurModification extends Controleur
{
    private ControleurErreur $controleurErreur;

    public function __construct(
        private UtilisateurService $service,
        private ProfilFactory $factory,
        private UserModificationFormFactory $modifFactory,
        private ProfilUpdateManager $manager,
        private FormValidator $validator,
        private FormHydrator $hydrator,
        private AvatarService $avatarService,
        private ViewFactory $viewFactory,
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
        $oldData = Session::getInstance()->popOrNull("data_profil_modification");
        $redirectTarget = Session::getInstance()->getOrNull('updateReturnTarget');


        try {
            $user = $this->service->getUtilisateurById($id);
            if(is_null($oldData)) $oldData = $this->modifFactory->updateFromRequest($user->getData(), $user->getRole());
            $target = $this->factory->createFromUser($user);
            $me = $this->service->getUtilisateurById(Session::getInstance()->getOrNullFromUser('id'));

            $access= $this->manager->execute($me, $target);

            $intermediaire = $this->viewFactory->createViewForUpdateUser($user->getRole());

            if(!$access){
                $this->redirectToProfile($id, $redirectTarget);
            }
        }
        catch (DataNotFoundException $e) {
            $this->redirectToProfile($id, $redirectTarget);
        }
        catch (Exception $e){
            $this->redirectToHomePage();
        }

        $this->afficherVue('utilisateur/modifier/modificationInformationsUtilisateur.php',
            [
                'titre' => "Modifier le profil",
                'form'=> $oldData,
                'erreurs' => Session::getInstance()->popOrNull("erreurs") ?? [],
                'user'=> $user,
                'intermediaire' => $intermediaire,
            ]
        );
    }


    #[PostMapping("/hub/utilisateur/profil/modifier")]
    public function modifierProfil(): void
    {
        $id = $_POST['id'] ?? '';
        $returnTarget = Session::getInstance()->popOrNull('updateReturnTarget');


        try {
            $user = $this->service->getUtilisateurById($id);
            $roleUser = $user->getRole();
            $form = $this->modifFactory->updateFromRequest($_POST, $roleUser);
        }
        catch (DataNotFoundException $e) {
            $this->redirectToProfile($id, $returnTarget);
        }
        catch (Exception $e) {
            $this->redirectToHomePage();
        }

        try {
            if ($id === '') {
                throw new InputException("Identifiant utilisateur manquant.");
            }

            $target = $this->factory->createFromUser($user);
            $currentUserId = Session::getInstance()->getOrNullFromUser('id');
            $me = $this->service->getUtilisateurById($currentUserId);
            if (!$this->manager->execute($me, $target)) {
                throw new ForbiddenException("Vous n'avez pas le droit de modifier ce profil.");
            }

            $this->validator->validateWithException($form);
            $user->updateDetails($_POST);
            $this->service->updateUtilisateur($user);

            Session::getInstance()->flash_success('Votre modification à bien été prise en compte !');
            $this->redirectToProfile($id, $returnTarget);
        }
        catch (ValidationException $e) {
            Session::getInstance()->set('erreurs', $e->errors);
            Session::getInstance()->set('data_profil_modification', $form);
            $this->redirect('hub', 'utilisateur/profil/modifier', ['id' => $id]);
        }
        catch (ForbiddenException $e) {
            Session::getInstance()->set('erreurs', $e->getMessage());
            $this->redirectToProfile($id, $returnTarget);
        }
        catch (Exception $e) {
            Session::getInstance()->flash_error($e->getMessage());
            Session::getInstance()->set('data_profil_modification', $form);
            $this->redirect('hub', 'utilisateur/profil/modifier', ['id' => $id]);
        }
    }

    #[PostMapping("/hub/utilisateur/profil/photo")]
    public function modifierPhoto(): void {
        $id = $_POST['id'] ?? '';
        $redirectTarget = Session::getInstance()->popOrNull('updateReturnTarget');
        try {
            $file = $_FILES['photo'] ?? null;
            $data = [
                ...$_POST,
                'tmpName' => (string) ($file['tmp_name'] ?? ''),
                'size'    => (int) ($file['size'] ?? 0),
                'error'   => (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE),
            ];
            $photo = $this->hydrator->hydrate(ModificationPhotoForm::class, $data);

            if($photo->error == UPLOAD_ERR_NO_FILE){
                throw new InputException("Photo de profil non valide.");
            }

        }catch (Exception $e){
            Session::getInstance()->flash_warning($e->getMessage());
            $this->redirectToProfile($id, $redirectTarget);
        }

        try {
            $this->validator->validateWithException($photo);

            $user = $this->service->getUtilisateurById($id);
            $cheminPublic = $this->avatarService->remplacerPhoto(
                $photo->tmpName,
                $user->getId(),
                $user->getPhotoprofil()
            );

            $user->setPhotoprofil($cheminPublic);
            $this->service->updateUtilisateur($user);
            $this->redirectToProfile($id, $redirectTarget);
        }
        catch (ValidationException $e){
            Session::getInstance()->set('erreurs', $e->errors);
            $this->redirectToProfile($id, $redirectTarget);
        }
        catch (DataNotFoundException $e){
            $this->redirectToProfile($id, $redirectTarget);
        }
        catch (Exception $e){
            $this->redirectToHomePage();
        }
    }

    #[GetMapping("/hub/utilisateur/archivage")]
    public function demandeDArchivageDUtilisateur(){
        $id = $_GET["id"] ?? '';
        $this->updateAArchiver($id,true);
        $this->redirect('hub', 'utilisateur/profil/modifier', ['id' => $id]);
    }

    #[GetMapping("/hub/utilisateur/desarchivage")]
    public function demandeDeDesarchivageDUtilisateur(){
        $id = $_GET["id"] ?? '';
        $this->updateAArchiver($id,false);
        $this->redirect('hub', 'utilisateur/profil/modifier', ['id' => $id]);

    }

    private function updateAArchiver(string $id, bool $val): void{
        if (!empty($id)) {
            try {
                $this->changeAArchiverValue($id, $val);
            } catch (\Exception $exception) {
                Session::getInstance()->flash_error("Erreur interne");
            }
        }
    }

    private function changeAArchiverValue(string $id, bool $val): void{
        $sql = 'UPDATE a_archiver SET a_archiver=:value WHERE id = :id';
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $statement = $pdo->prepare($sql);
        $statement->execute([':id' => $id, ':value' => $val]);
    }


}