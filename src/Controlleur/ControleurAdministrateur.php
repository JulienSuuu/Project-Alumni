<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\AdminOnly;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;
use WebApp\Services\utilisateur\UtilisateurService;

#[Controler]
#[AdminOnly]
#[RequireActif]
class ControleurAdministrateur extends Controleur
{
    public function __construct(
        private readonly AuthRepository $authRepository,
        private readonly UtilisateurService $utilisateurService,
    ) {}

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/administrateur/utilisateur/suspendre")]
    public function suspendre(): void
    {
        $id = $_GET["id"] ?? '';
        $this->updateState($id, EtatUtilisateur::SUSPENDU);
        $this->redirect("hub", "utilisateurs");
    }

    private function updateState(string $id, EtatUtilisateur $etat): void
    {
        if (!empty($id)) {
            try {
                $utilisateur = $this->utilisateurService->getUtilisateurById($id);
                if ($utilisateur->getEtat() !== EtatUtilisateur::INVITE) {
                    $this->authRepository->updateState($id, $etat);
                    Session::getInstance()->flash_success("Le compte #$id a été $etat->value.");
                } else {
                    Session::getInstance()->flash_warning("Le compte est en invité, impossible de le modifier pour l'instant.");
                }
            } catch (DataNotFoundException $exception) {
                Session::getInstance()->flash_error("Le compte #$id n'existe pas.");
            } catch (\Exception $exception) {
                Session::getInstance()->flash_error("Erreur interne.");
            }
        }
    }

    #[GetMapping("/administrateur/utilisateur/archiver")]
    public function archiver(): void
    {
        $id = $_GET["id"] ?? '';
        $this->updateState($id, EtatUtilisateur::ARCHIVE);
        $this->redirect("hub", "utilisateurs");
    }

    #[GetMapping("/administrateur/utilisateur/reactiver")]
    public function reactiver(): void
    {
        $id = $_GET["id"] ?? '';
        if (!empty($id)) {
            try {
                $this->authRepository->updateState($id, EtatUtilisateur::ACTIF);
                Session::getInstance()->flash_success("Le compte #$id a été réactivé.");
            } catch (\Exception $exception) {
                Session::getInstance()->flash_error("Erreur interne.");
            }
        }
        $this->redirect("hub", "utilisateurs");
    }
}