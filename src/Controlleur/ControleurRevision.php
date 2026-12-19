<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Factory\WhereClauseFactory;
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
        private WhereClauseFactory $candidatureFactory,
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
        $tri = $_GET['tri'] ?? 'date';
        $ordre = strtoupper($_GET['ordre'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
        $where = $_GET['where'] ?? [];

        try {
            $clauses = array_merge([
                "recherche" => $recherche,
            ], $this->candidatureFactory->getClauseCandidatureForUser(Session::getInstance()->getOrNullFromUser('id') ?? '', $where));

            $totalCandidatures = $this->candidatureRepository->getTotal($where, $clauses);
            $totalPages = max(1, (int)ceil($totalCandidatures / $parPage));
            $pageActuelle = min($pageActuelle, $totalPages);


            $candidatures = $this->candidatureRepository->getPage(
                page: $pageActuelle,
                parPage: $parPage,
                filters: $clauses,
                where: $where,
                sortKey: $tri,
                direction: $ordre
            );

            $conflitsDoublons = $this->candidatureService->getInfosConflitsPourPage($candidatures->items);
            $config = $this->candidatureService->getConfig();
            $this->afficherVue('candidature/reviserDemandes.php', [
                'titre' => 'Révision des candidatures',
                'candidatures' => $candidatures->items,
                'conflitsDoublons' => $conflitsDoublons,
                'page' => $candidatures->page(),
                'parPage' => $candidatures->perPage(),
                'totalCandidatures' => $totalCandidatures,
                'totalPages' => $totalPages,
                'recherche' => $recherche,
                'tri' => $tri,
                'ordre' => $ordre,
                'config' => $config,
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