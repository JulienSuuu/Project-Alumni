<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\AdminOnly;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ValidationException;
use WebApp\Factory\UserCreateFactoryDto;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Services\DepartementService;
use WebApp\Services\ParcoursService;
use WebApp\Services\UtilisateurService;
use WebApp\Validator\Hydrator\FormHydrator;

#[Controler]
#[AdminOnly]
#[RequireActif]
class ControleurUtilisateurs extends Controleur
{



    public function __construct(
        private UtilisateurService $service,
        private UserCreateFactoryDto $userFormFactory,
        private FormHydrator $hydrator,
        private ParcoursService $parcoursService,
        private DepartementService $departementService,
    ){

    }

    #[PostMapping("/admin/utilisateurs/suppression")]
    public function supprimerUtilisateur(){
        $id = $_POST["id"] ?? "";

        if (empty($id)) {
            Session::getInstance()->flash_warning("Identifiant invalide.");
            $this->redirect("admin", "utilisateurs");
        }

        $sessionUserId = Session::getInstance()->getOrNullFromUser("id") ?? '';
        if ($id === $sessionUserId) {
            Session::getInstance()->flash_warning("Vous ne pouvez pas supprimer votre propre compte.");
            $this->redirect("admin", "utilisateurs");
        }

        try {
            $this->service->deleteUtilisateur($id);
            Session::getInstance()->flash_success("L'utilisateur a bien été supprimé.");
            $this->redirect("admin", "utilisateurs");
        } catch (DataNotFoundException $e) {
            Session::getInstance()->flash_warning($e->getMessage());
            $this->redirect("admin", "utilisateurs");
        }
    }

    #[PostMapping("/admin/utilisateurs/creation")]
    public function creerUtilisateur(){
        try {
            $dto = $this->userFormFactory->createFromRequest($_POST);
        }catch (\InvalidArgumentException $e){
            Session::getInstance()->flash_warning($e->getMessage());
            $dto = $this->hydrator->hydrate(UserCreateDtoForm::class, $_POST);
            Session::getInstance()->set('oldData', $dto);
            $this->redirect("admin", "utilisateurs/creation");
        }

        try {
            $this->service->createAndSave($dto);
            Session::getInstance()->flash_success("l'utilisateur ".$dto->nom." a été créé avec succés !");
            $this->redirect("admin", "utilisateurs/creation");
        }
        catch (ValidationException|DataNotFoundException $e){
            Session::getInstance()->set("errors", $e->errors);
            Session::getInstance()->set("oldData", $dto);
            $this->redirect("admin", "utilisateurs/creation");
        }
        catch (\Exception $e){
            Session::getInstance()->flash_warning($e->getMessage());
            $dto->email = null;
            Session::getInstance()->set("oldData", $dto);
            $this->redirect("admin", "utilisateurs/creation");
        }
    }

    #[GetMapping("/admin/utilisateurs/creation")]
    public function afficherFormulaireDeCreation(){
        $oldData = Session::getInstance()->popOrNull('oldData') ?? new UserCreateDtoForm();
        $errors = Session::getInstance()->popOrNull("errors") ?? [];
        $roles = Role::cases();
        $parcoursList = $this->parcoursService->getParcours();
        $departementsList = $this->departementService->getAllDepartements();

        $this->afficherVue("utilisateur/creer.php", [
            'titre' => "Création d'un nouvel utilisateur",
            'oldData' => $oldData,
            'roles' => $roles,
            'parcoursList' => $parcoursList,
            'departementsList' => $departementsList,
            'errors' => $errors
        ]);
    }

    #[GetMapping("/utilisateur/verifierMail")]
    public function verifierMail(): void {
        $nonce = $_GET['nonce'] ?? '';
        try{
            $this->service->verifierMail($nonce);
            $this->afficherVue(
                cheminVue: 'utilisateur/verifierMail.php',
                parametres : ["titre"=> "Verification Mail"]);

        }catch (\Exception $e){
            print_r($e->getMessage());}
    }


    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }
}