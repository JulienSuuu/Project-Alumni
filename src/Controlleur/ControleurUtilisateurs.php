<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\AdminOnly;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Exceptions\ValidationException;
use WebApp\Factory\UserCreateFactoryDto;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\DepartementService;
use WebApp\Services\ParcoursService;
use WebApp\Services\ProfileConsultationService;
use WebApp\Services\UserCreationService;
use WebApp\Services\UtilisateurService;
use WebApp\Validator\Hydrator\FormHydrator;

#[Controler]
#[AdminOnly]
#[RequireActif]
class ControleurUtilisateurs extends Controleur
{

    private ControleurErreur $controleurErreur;

    public function __construct(
        private UtilisateurService $service,
        private UserCreationService $userCreationService,
        private ParcoursService $parcoursService,
        private DepartementService $departementService,
        private ProfileConsultationService $profilConsultationService,

    ){
        $this->controleurErreur = new ControleurErreur('layout.php');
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
    public function creerUtilisateur(): void
    {
        $resultat = $this->userCreationService->createAndSaveFromRequest($_POST);

        if ($resultat->success) {
            Session::getInstance()->flash_success($resultat->message);
            $this->redirect("admin", "utilisateurs/creation");
        }

        Session::getInstance()->flash_warning($resultat->message);

        if ($resultat->dto !== null) {
            $dto = $resultat->dto;
            if ($resultat->clearEmail) {
                $dto->email = null;
            }
            Session::getInstance()->set('oldData', $dto);
        }

        if ($resultat->errors !== []) {
            Session::getInstance()->set("errors", $resultat->errors);
        }

        $this->redirect("admin", "utilisateurs/creation");
    }

    #[GetMapping("/hub/utilisateurs/profil")]
    #[All_Is_Granted]
    public function afficherCompteUtilisateur(): void
    {
        $id = $_GET["id"] ?? '';
        /**
         * @var ReturnTarget $fallBack
         */
        $fallBack = Session::getInstance()->popOrNull("fallBack");

        if ($id === '') {
            Session::getInstance()->flash_warning("Utilisateur Inconnu");
            $this->fallBack($fallBack);
        }

        try {
            $connectedUserId = Session::getInstance()->getOrNullFromUser("id");
            $resultat = $this->profilConsultationService->consulter($id, $connectedUserId);

            if ($resultat->redirectToSelf) {
                $this->redirect("hub", "me");
            }

            Session::getInstance()->set(
                'updateReturnTarget',
                new ReturnTarget("hub", "utilisateurs/profil", ['id' => $resultat->profil->id])
            );

            $this->afficherVue($resultat->view, [
                'titre' => 'Compte d\'utilisateur',
                'profil' => $resultat->profil,
            ]);
        }
        catch (ForbiddenException $e){
            $this->controleurErreur->forbidden(
                $e->getMessage(),
                [
                    "controleur" => $fallBack?->controller ?? "hub",
                    "action" => $fallBack?->action ?? "index",
                    "params" => $fallBack?->params ?? []
                ]
            );
        }
        catch (\Throwable $e) {
            Session::getInstance()->flash_warning("Utilisateur $id inconnu");
            $this->fallBack($fallBack);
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


    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }
}