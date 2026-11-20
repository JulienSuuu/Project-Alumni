<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Factory\WhereClauseCandidatureFactory;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\CandidatureRepository;
use WebApp\Services\CandidatureService;

#[Controler]
#[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
#[RequireStates([EtatUtilisateur::ACTIF])]
class ControleurRevision extends Controleur
{

    function __construct(
        private CandidatureService            $candidatureService,
        private CandidatureRepository         $candidatureRepository,
        private WhereClauseCandidatureFactory $candidatureFactory,
    )
    {
    }

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/revision/candidatures")]
    public function reviserCandidatures(): void
    {
        $pageActuelle = max(1, (int)($_GET['page'] ?? 1));
        $parPage = max(1, (int)($_GET['parPage'] ?? 10));
        $recherche = trim($_GET['recherche'] ?? '');
        $filtreStatut = trim($_GET['statut'] ?? '');
        $tri = $_GET['tri'] ?? 'date';
        $ordre = strtoupper($_GET['ordre'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';

        try {
            $clauses = array_merge([
                "recherche" => $recherche,
                "etat" => $filtreStatut,
            ], $this->candidatureFactory->getClauseForUser(Session::getInstance()->getOrNullFromUser('id') ?? ''));

            $totalCandidatures = $this->candidatureRepository->getTotalCandidatures($clauses);
            $totalPages = max(1, (int)ceil($totalCandidatures / $parPage));
            $pageActuelle = min($pageActuelle, $totalPages);


            $candidatures = $this->candidatureRepository->getPage(
                $clauses,
                $pageActuelle,
                $parPage,
                $tri,
                $ordre
            );

            $conflitsDoublons = $this->candidatureService->getInfosConflitsPourPage($candidatures);

            $this->afficherVue('candidature/reviserDemandes.php', [
                'titre' => 'Révision des candidatures',
                'candidatures' => $candidatures,
                'conflitsDoublons' => $conflitsDoublons,
                'pageActuelle' => $pageActuelle,
                'parPage' => $parPage,
                'totalCandidatures' => $totalCandidatures,
                'totalPages' => $totalPages,
                'recherche' => $recherche,
                'filtreStatut' => $filtreStatut,
                'tri' => $tri,
                'ordre' => $ordre,
            ]);
        } catch (DataNotFoundException|\Exception $exception) {
            $this->redirect("hub", "index");
        }
    }

    #[PostMapping("/candidature/accepter")]
    public function accepterDemande(): void
    {
        try {
            $this->candidatureService->gererDemande($_POST['id'], EtatCandidature::ACCEPTE);
            Session::getInstance()->flash_success("La candidature a bien été validée et le compte invité a été créé.");
        } catch (\Throwable $e) {
            Session::getInstance()->set("erreur_modale_candidature", $e->getMessage());
        }
        $this->redirect("revision", "candidatures");
    }

    #[PostMapping("/candidature/refuser")]
    public function refuserDemande(): void
    {
        try {
            $this->candidatureService->gererDemande($_POST['id'], EtatCandidature::REFUSE);
            Session::getInstance()->flash_info("La candidature a été refusée.");
        } catch (\Throwable $e) {
            Session::getInstance()->set("erreur_modale_candidature", $e->getMessage());
        }
        $this->redirect("revision", "candidatures");
    }

    #[PostMapping("/candidature/action-groupee")]
    public function actionGroupee(): void
    {
        $ids = $_POST['ids'] ?? [];
        if (empty($ids)) {
            Session::getInstance()->flash_warning("Aucune candidature sélectionnée.");
            $this->redirect("revision", "candidatures");
        }

        $etat = ($_POST['action_type'] ?? '') === 'accepter' ? EtatCandidature::ACCEPTE : EtatCandidature::REFUSE;
        try {
            $this->candidatureService->gererDemandeGroupe($ids, $etat);
            Session::getInstance()->flash_success("La sélection a bien été traitée.");
        } catch (\Throwable $e) {
            Session::getInstance()->set("erreur_modale_candidature", $e->getMessage());
        }
        $this->redirect("revision", "candidatures");
    }
}