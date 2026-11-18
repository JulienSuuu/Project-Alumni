<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatCandidature;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\CandidatureLookupRepository;
use WebApp\Modele\Repository\CandidatureRepository;
use WebApp\Services\CandidatureService;
use WebApp\Services\ParcoursService;

#[Controler]
#[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
#[RequireStates([EtatUtilisateur::ACTIF])]
class ControleurRevision extends Controleur
{
	private ControleurErreur $erreur;

	function __construct(
		private CandidatureService          $candidatureService,
		private CandidatureRepository $candidatureRepository,
	)
	{
		$this->erreur = new ControleurErreur($this->getLayout());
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

		try {
			$candidatures = $this->candidatureRepository->getPage($pageActuelle, $parPage);
			$totalCandidatures = $this->candidatureRepository->getTotalCandidatures();
			$totalPages = (int)ceil($totalCandidatures / $parPage);

			$this->afficherVue('candidature/reviserDemandes.php', [
				'titre' => 'Révision des candidatures',
				'candidatures' => $candidatures,
				'pageActuelle' => $pageActuelle,
				'parPage' => $parPage,
				'totalPages' => $totalPages,
				'recherche' => $_GET['recherche'] ?? '',
				'filtreStatut' => $_GET['statut'] ?? '',
			]);
		} catch (DataNotFoundException|\Exception $exception) {
			$this->redirect("hub", "index");
		}

	}

	#[PostMapping("/candidature/accepter")]
	public function accepterDemande()
	{
        $id = $_POST['id'];
        try {
            $this->candidatureService->gererDemande($id, EtatCandidature::ACCEPTE);
            $this->candidatureService->gererCreationAlumni($this->candidatureRepository->getCandidatureById($id));
        }catch (\Exception $e){

        }


		$this->candidatureService->gererDemande($_POST['id'], EtatCandidature::ACCEPTE);
		$this->candidatureService->gererCreationAlumni($this->candidatureRepository->getCandidatureById($_POST['id']));
		$this->redirect("resivion", "candidatures");
	}

	#[PostMapping("/candidature/refuser")]
	public function refuserDemande()
	{
		$this->candidatureService->gererDemande($_POST['id'], EtatCandidature::REFUSE);
        $this->redirect("resivion", "candidatures");

    }

	#[PostMapping("/candidature/action-groupee")]
	public function actionGroupee()
	{
		$etat = $_POST['action_type'] == 'accepter' ? EtatCandidature::ACCEPTE : EtatCandidature::REFUSE;
		$this->candidatureService->gererDemandeGroupe($_POST['ids'] ?? [], $etat);
		$this->reviserCandidatures();
	}
}