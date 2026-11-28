<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\Inject;
use WebApp\Attributes\routeur\AdminOnly;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ForbiddenException;
use WebApp\Factory\ButtonFactory;
use WebApp\Factory\FallBackFactory;
use WebApp\Factory\ProfilFactory;
use WebApp\Lib\Session;
use WebApp\Manager\Manager;
use WebApp\Modele\DataObject\base\RoleAwareInterface;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ButtonReturn;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;
use WebApp\Modele\Repository\utilisateur\extension\UtilisateurLookupRepository;
use WebApp\Securite\Rule\base\ProfileReadInterface;
use WebApp\Services\UtilisateurService;

#[Controler]
#[AdminOnly]
#[RequireActif]
class ControleurAdministrateur extends Controleur
{
    public function __construct(
        private readonly UtilisateurLookupRepository        $utilisateurRepository,
        private readonly AuthRepository               $authRepository,
        private readonly UtilisateurService $utilisateurService,
        private readonly FallBackFactory $fallBackFactory,
        private readonly ButtonFactory $buttonFactory,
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
        $this->redirect("admin", "utilisateurs");
    }

    private function updateState(string $id, EtatUtilisateur $etat): void{
        if (!empty($id)) {
            try {
                $utilisateur = $this->utilisateurService->getUtilisateurById($id);
                if ($utilisateur->getEtat() !== EtatUtilisateur::INVITE) {
                    $this->authRepository->updateState($id, $etat);
                    Session::getInstance()->flash_success("le compte #$id a été $etat->value");
                }else {
                    Session::getInstance()->flash_warning("Le compte est en invité impossible de le modifier pour l'instant.");
                }
            }catch (DataNotFoundException $exception) {
                Session::getInstance()->flash_error("Le compte #$id n'existe pas.");
            } catch (\Exception $exception) {
                Session::getInstance()->flash_error("Erreur interne");
            }
        }
    }

    #[GetMapping("/administrateur/utilisateur/archiver")]
    public function archiver(): void {
        $id = $_GET["id"] ?? '';
        $this->updateState($id, EtatUtilisateur::ARCHIVE);
        $this->redirect("admin", "utilisateurs");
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
            }
        }
        $this->redirect("admin", "utilisateurs");
    }

    #[GetMapping("/hub/utilisateurs")]
    public function gestionUtilisateur(): void
    {
        $pageActuelle = max(1, (int) ($_GET['page'] ?? 1));
        $parPage = max(1, (int) ($_GET["parPage"] ?? 10));

        try {
            $id = Session::getInstance()->getFromUser("id");
            $role = Session::getInstance()->getFromUser("role");

            $fallback = $this->fallBackFactory->createFallBackForUserList($role);
            $button = $this->buttonFactory->createReturnButtonForUserList($role);

            Session::getInstance()->setReturnButton($button);
            Session::getInstance()->setFallBack($fallback);

            $utilisateurs = $this->utilisateurRepository->getPage($pageActuelle, $id, $parPage);
            $totalUtilisateurs = $this->utilisateurRepository->getTotalUtilisateurs();
            $totalPages = (int) ceil($totalUtilisateurs / $parPage);

            self::afficherVue('utilisateur/liste.php', [
                'titre' => 'Liste des utilisateurs',
                'utilisateurs' => $utilisateurs,
                'totalUtilisateurs' => $totalUtilisateurs,
                'pageActuelle' => $pageActuelle,
                'totalPages' => $totalPages
            ]);
        } catch (DataNotFoundException|\Exception $exception) {
            $this->redirect("hub", "index");
        }
    }
}