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
use WebApp\Modele\Repository\utilisateur\extension\UtilisateurLookupRepository;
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
    ) {}

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/hub/utilisateurs/profil")]
    public function afficherCompteUtilisateur(): void
    {
        $id = $_GET["id"] ?? '';
        if (empty($id)) {
            $this->redirect("hub", "utilisateurs");
        }

        try {
            $utilisateur = $this->utilisateurService->getUtilisateurById($id);

            self::afficherVue('Administrateur/affichageCompteUtilisateur.php', [
                'titre' => 'Compte d\'utilisateur',
                'profil' => $utilisateur
            ]);
        } catch (\Exception $exception) {
            $this->redirect("hub", "utilisateurs");
        }
    }

    #[GetMapping("/administrateur/utilisateur/suspendre")]
    public function suspendre(): void
    {
        $id = $_GET["id"] ?? '';
        if (!empty($id)) {
            try {
                $this->authRepository->updateState($id, EtatUtilisateur::SUSPENDU);
            } catch (\Exception $exception) {
            }
        }
        $this->redirect("hub", "utilisateurs/profil", ["id" => $id]);
    }

    #[GetMapping("/administrateur/utilisateur/reactiver")]
    public function reactiver(): void
    {
        $id = $_GET["id"] ?? '';
        if (!empty($id)) {
            try {
                $this->authRepository->updateState($id, EtatUtilisateur::ACTIF);
            } catch (\Exception $exception) {
            }
        }
        $this->redirect("hub", "utilisateurs/profil", ["id" => $id]);
    }

    #[GetMapping("/hub/utilisateurs")]
    public function gestionUtilisateur(): void
    {
        $pageActuelle = max(1, (int) ($_GET['page'] ?? 1));
        $parPage = max(1, (int) ($_GET["parPage"] ?? 10));

        try {
            $id = Session::getInstance()->getFromUser("id");

            $utilisateurs = $this->utilisateurRepository->getPage($pageActuelle, $id, $parPage);
            $totalUtilisateurs = $this->utilisateurRepository->getTotalUtilisateurs();
            $totalPages = (int) ceil($totalUtilisateurs / $parPage);

            self::afficherVue('Administrateur/gestionUtilisateur.php', [
                'titre' => 'Liste des utilisateurs',
                'utilisateurs' => $utilisateurs,
                'pageActuelle' => $pageActuelle,
                'totalPages' => $totalPages
            ]);
        } catch (DataNotFoundException|\Exception $exception) {
            $this->redirect("hub", "index");
        }
    }
}