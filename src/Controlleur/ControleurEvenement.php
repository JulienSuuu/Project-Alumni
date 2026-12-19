<?php

namespace WebApp\Controlleur;

use DateInterval;
use DateMalformedStringException;
use DateTime;
use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\AdminOnly;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderEvenement;
use WebApp\Modele\DataObject\entity\publication\Evenement;
use WebApp\Modele\DataObject\entity\publication\Publication;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\enum\TypeEvenement;
use WebApp\Modele\Repository\DepartementRepository;
use WebApp\Modele\Repository\publication\EvenementRepository;
use WebApp\Services\DepartementService;
use WebApp\Services\publication\EventListService;

#[Controler]
#[All_Is_Granted]
#[RequireActif]
class ControleurEvenement extends Controleur
{
	private ControleurErreur $controleurErreur;
    public function __construct(
        private DepartementService $departementService,
        private EvenementRepository $evenementRepository,
        private EventListService $eventListService,
    ) {}

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

//	/**
//	 * @throws DateMalformedStringException
//	 */
//	#[GetMapping("/hub/evenements")]
//    public function afficherEvenements(): void
//    {
//        $pageActuelle = max(1, (int)($_GET['page'] ?? 1));
//        $parPage = max(1, (int)($_GET['parPage'] ?? 6));
//        $recherche = trim((string)($_GET['recherche'] ?? ''));
//        $filtreDepartement = trim((string)($_GET['departement'] ?? ''));
//        $filtreType = trim((string)($_GET['type'] ?? ''));
//        $where = is_array($_GET['where'] ?? null) ? $_GET['where'] : [];
//
//        $role = Session::getInstance()->getOrNullFromUser('role');
//        $estAdmin = in_array($role, [Role::AdminSystem, Role::AdminSystem->value], true);
//        $peutPublier = in_array($role, [
//            Role::AdminSystem, Role::AdminSystem->value,
//            Role::PREA, Role::PREA->value,
//            Role::Departement, Role::Departement->value
//        ], true);
//
//        $onglet = ($estAdmin && ($_GET['onglet'] ?? '') === 'supprimees') ? 'supprimees' : 'actives';
//
//        $departements = $this->departementService->getDepartements();
//        $typesEvenements = [];
//        foreach (TypeEvenement::cases() as $case) {
//            $typesEvenements[$case->value] = $case->value;
//        }
//
//        $tousLesEvenements = $this->evenementRepository->getEvenementsByDepartement($departements);
//        $idsSupprimesSession = Session::getInstance()->getOrNull('evenements_supprimes_demo') ?? [];
//
//        foreach ($tousLesEvenements as &$event) {
//            if (in_array($event['id'], $idsSupprimesSession, true)) {
//                $event['etat'] = 'supprimé';
//            }
//        }
//        unset($event);
//
//        $evenementsFiltres = array_values(array_filter(
//            $tousLesEvenements,
//            function (array $event) use ($recherche, $filtreDepartement, $filtreType, $where): bool {
//                if ($recherche !== '') {
//                    $texte = mb_strtolower($event['titre'] . ' ' . $event['description'] . ' ' . $event['auteur'], 'UTF-8');
//                    if (!str_contains($texte, mb_strtolower($recherche, 'UTF-8'))) {
//                        return false;
//                    }
//                }
//
//                if ($filtreDepartement !== '' && !$this->verifierDepartement($event, $filtreDepartement)) {
//                    return false;
//                }
//
//                if ($filtreType !== '' && mb_strtolower($event['type'], 'UTF-8') !== mb_strtolower($filtreType, 'UTF-8')) {
//                    return false;
//                }
//
//                if (!empty($where) && !$this->verifierCriteresWhere($event, $where)) {
//                    return false;
//                }
//
//                return true;
//            }
//        ));
//
//        $evenementsActifs = [];
//        $evenementsSupprimes = [];
//        foreach ($evenementsFiltres as $event) {
//            if (($event['etat'] ?? '') === 'supprimé') {
//                $evenementsSupprimes[] = $event;
//            } else {
//                $evenementsActifs[] = $event;
//            }
//        }
//
//        $listeCourante = ($onglet === 'supprimees') ? $evenementsSupprimes : $evenementsActifs;
//
//        $totalEvenements = count($listeCourante);
//        $totalPages = max(1, (int)ceil($totalEvenements / $parPage));
//        $pageActuelle = min($pageActuelle, $totalPages);
//        $offset = ($pageActuelle - 1) * $parPage;
//        $evenementsPage = array_slice($listeCourante, $offset, $parPage);
//
//        $this->afficherVue('evenement/liste.php', [
//            'titre' => "Publications d'événements",
//            'evenements' => $evenementsPage,
//            'totalEvenements' => $totalEvenements,
//            'nbActives' => count($evenementsActifs),
//            'nbSupprimees' => count($evenementsSupprimes),
//            'onglet' => $onglet,
//            'estAdmin' => $estAdmin,
//            'peutPublier' => $peutPublier,
//            'departements' => $departements,
//            'typesEvenements' => $typesEvenements,
//        ]);
//    }

    #[GetMapping("/hub/evenements/formulaire")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    public function afficherFormulaireCreationEvenement(): void
    {
        $departements = $this->departementService->getDepartements();
        //Donner un arttibut pour les erreurs du nom errors
        $type = TypeEvenement::cases();
        $this->afficherVue('evenement/creer.php', [
            'titre' => "Creer un événement",
            'type' => $type,
            'departements' => $departements,
        ]);
    }

	/**
	 * @throws DateMalformedStringException
	 * @throws DataNotFoundException
	 */
	#[PostMapping("/hub/evenements/creation")]
    #[Is_Granted([Role::Departement, Role::PREA])]
    public function creerEvenement(): void
    {
        //On récupère toutes les infos passées dans le $_POST
        //les noms des éléments : $_POST['titre'], $_POST['type'], $_POST['dateDebut'], $_POST['dateFin'] et $_POST['contenu'] et $_POST['afficheEvenement']
        //dateDebut est obligatoirement supérieure à la date actuelle
        //Il faut vérifier que dateFin>dateDebut
		$userId = null;
		try {
			$userId = Session::getInstance()->getFromUser('id');
		} catch (DataNotFoundException $e){
			$this->controleurErreur->notFound(redirection:[
				"controleur" =>'hub',
				"action" => "evenements"
			]);
		}
		$dateDebut = new DateTime($_POST["dateDebut"]);
		//Rajoute un jour a la date de debut si datefin existe pas
		$dateFin = !empty($_POST["dateFin"])
			? new DateTime($_POST["dateFin"])
			: (clone $dateDebut)->add(new DateInterval('P1D'));
		if($dateFin > $dateDebut) {
			$event = new BuilderEvenement()
				->setTitre($_POST["titre"])
				->setContenu($_POST["contenu"])
				->setAffiche($_POST["afficheEvenement"] ?? null)
				->setTypeEvenement(TypeEvenement::from($_POST["type"]))
				->setDateDebut($dateDebut)
				->setDateFin($dateFin)
				->setDatePublication(new DateTime())
				->setIdCreateur($userId)
				->setDateExpiration($dateFin)
				->setHeureDebut($dateDebut)
				->setHeureFin($dateFin)
				->build();
			$this->evenementRepository->save($event);
			$this->evenementRepository->assignDepartement($_POST["departements"], $event);
			$this->redirect('hub', 'evenements');
		}
    }

    private function verifierDepartement(array $event, string $codeDep): bool
    {
        if ($codeDep === 'GLOBAL') {
            return empty($event['departements']);
        }
        return in_array($codeDep, $event['departements'] ?? [], true);
    }


    /**
     * Applique les critères de la CriteriaBar (equals, not_equals, inf, sup, between) sur un événement.
     * @param array<string, mixed> $event
     * @param array<string, mixed> $where
     */
    private function verifierCriteresWhere(array $event, array $where): bool
    {
        $mapChamp = static function (array $ev, string $field): string {
        return match ($field) {
            'titre' => (string)($ev['titre'] ?? ''),
            'auteur' => (string)($ev['auteur'] ?? ''),
            'type' => (string)($ev['type'] ?? ''),
            'date_debut' => substr((string)($ev['dateDebut'] ?? ''), 0, 10),
            'date_fin' => substr((string)($ev['dateFin'] ?? ''), 0, 10),
            'date_publication' => substr((string)($ev['datePublication'] ?? ''), 0, 10),
            default => (string)($ev[$field] ?? ''),
        };
    };

        foreach ($where as $op => $fields) {
            if (!is_array($fields)) {
                continue;
            }

            foreach ($fields as $field => $values) {
                if ($field === 'departement') {
                    $list = is_array($values) ? $values : [$values];
                    $matchAny = false;
                    foreach ($list as $val) {
                        if (is_scalar($val) && $this->verifierDepartement($event, (string)$val)) {
                            $matchAny = true;
                            break;
                        }
                    }
                    if ($op === 'equals' && !$matchAny) {
                        return false;
                    }
                    if ($op === 'not_equals' && $matchAny) {
                        return false;
                    }
                    continue;
                }

                $valEvent = mb_strtolower($mapChamp($event, (string)$field), 'UTF-8');

                if ($op === 'between' && is_array($values)) {
                    $mins = is_array($values['min'] ?? null) ? array_values($values['min']) : [];
                    $maxs = is_array($values['max'] ?? null) ? array_values($values['max']) : [];
                    $matchedRange = false;
                    $count = max(count($mins), count($maxs));
                    for ($i = 0; $i < $count; $i++) {
                        $min = mb_strtolower(trim((string)($mins[$i] ?? '')), 'UTF-8');
                        $max = mb_strtolower(trim((string)($maxs[$i] ?? '')), 'UTF-8');
                        if (($min === '' || $valEvent >= $min) && ($max === '' || $valEvent <= $max)) {
                            $matchedRange = true;
                            break;
                        }
                    }
                    if (!$matchedRange) {
                        return false;
                    }
                    continue;
                }

                $list = is_array($values) ? $values : [$values];
                $cleanList = [];
                foreach ($list as $v) {
                    if (is_scalar($v) && trim((string)$v) !== '') {
                        $cleanList[] = mb_strtolower(trim((string)$v), 'UTF-8');
                    }
                }
                if (empty($cleanList)) {
                    continue;
                }

                $ok = match ($op) {
                    'equals' => array_any($cleanList, fn(string $c) => str_contains($valEvent, $c)),
                    'not_equals' => !array_any($cleanList, fn(string $c) => str_contains($valEvent, $c)),
                    'inf' => array_any($cleanList, fn(string $c) => $valEvent < $c),
                    'sup' => array_any($cleanList, fn(string $c) => $valEvent > $c),
                    default => true,
                };

                if (!$ok) {
                    return false;
                }
            }
        }

        return true;
    }

//    /**
//     * @param array<string, string> $departements
//     * @return array<int, array<string, mixed>>
//     */
//    private function getEvenementsTemporaires(array $departements): array
//    {
//        $codesDep = array_keys($departements);
//        $dep1 = $codesDep[0] ?? 'INFO';
//        $dep2 = $codesDep[1] ?? $dep1;
//        $labelDep1 = $departements[$dep1] ?? $dep1;
//        $labelDep2 = $departements[$dep2] ?? $dep2;
//
//        return [
//            [
//                'id' => 'evt-1',
//                'titre' => 'Forum Entreprises & Alternance de l\'IUT',
//                'description' => "Le PREA organise la rencontre annuelle entre nos anciens diplômés, les entreprises partenaires et les étudiants de BUT. Venez présenter votre parcours, échanger sur vos métiers et rencontrer les futurs alternants sur le campus de Montpellier.",
//                'type' => TypeEvenement::FORUM->value,
//                'etat' => 'ouvert',
//                'datePublication' => '2026-11-18',
//                'dateDebut' => '2026-12-10 09:00',
//                'dateFin' => '2026-12-10 17:00',
//                'auteur' => 'PREA — IUT Montpellier-Sète',
//                'departements' => [],
//            ],
//            [
//                'id' => 'evt-2',
//                'titre' => 'Table ronde : Métiers et débouchés après le BUT',
//                'description' => "Nous invitons nos anciens étudiants à venir témoigner devant les promotions actuelles sur leur insertion professionnelle, les poursuites d'études en école d'ingénieurs ou master, et les compétences clés recherchées aujourd'hui.",
//                'type' => TypeEvenement::TAB_RONDE->value,
//                'etat' => 'ouvert',
//                'datePublication' => '2026-11-15',
//                'dateDebut' => '2026-12-04 14:00',
//                'dateFin' => '2026-12-04 16:30',
//                'auteur' => 'Département ' . $labelDep1,
//                'departements' => [$dep1],
//            ],
//            [
//                'id' => 'evt-3',
//                'titre' => 'Conférence : Retour d\'expérience sur l\'entrepreneuriat',
//                'description' => "Deux alumni ayant créé leur entreprise moins de 3 ans après leur diplôme partagent leurs conseils, les aides disponibles et les défis rencontrés au lancement de leur activité.",
//                'type' => TypeEvenement::CONFERENCE->value,
//                'etat' => 'ouvert',
//                'datePublication' => '2026-11-12',
//                'dateDebut' => '2026-12-18 18:00',
//                'dateFin' => '2026-12-18 20:00',
//                'auteur' => 'PREA — IUT Montpellier-Sète',
//                'departements' => array_values(array_unique([$dep1, $dep2])),
//            ],
//            [
//                'id' => 'evt-4',
//                'titre' => 'Intervention en cours : Préparation aux entretiens techniques',
//                'description' => "Atelier pratique encadré par des anciens diplômés pour aider les étudiants de 3e année à préparer leur CV, leur portfolio et leurs entretiens d'embauche pour le stage de fin d'études.",
//                'type' => TypeEvenement::INTERVENTION->value,
//                'etat' => 'ouvert',
//                'datePublication' => '2026-11-10',
//                'dateDebut' => '2027-01-15 10:00',
//                'dateFin' => '2027-01-15 12:00',
//                'auteur' => 'Département ' . $labelDep2,
//                'departements' => [$dep2],
//            ],
//            [
//                'id' => 'evt-5',
//                'titre' => 'Soirée de rentrée du réseau Alumni',
//                'description' => "Moment convivial de retrouvailles entre diplômés de toutes les promotions pour lancer l'année universitaire et découvrir les projets du réseau.",
//                'type' => TypeEvenement::FORUM->value,
//                'etat' => 'expiré',
//                'datePublication' => '2026-09-20',
//                'dateDebut' => '2026-10-15 18:30',
//                'dateFin' => '2026-10-15 21:30',
//                'auteur' => 'PREA — IUT Montpellier-Sète',
//                'departements' => [],
//            ],
//            [
//                'id' => 'evt-6',
//                'titre' => 'Atelier CV (session annulée)',
//                'description' => "Cette publication a été retirée suite au report de l'atelier au semestre suivant.",
//                'type' => TypeEvenement::INTERVENTION->value,
//                'etat' => 'supprimé',
//                'datePublication' => '2026-10-02',
//                'dateDebut' => '2026-11-05 14:00',
//                'dateFin' => '2026-11-05 16:00',
//                'auteur' => 'Département ' . $labelDep1,
//                'departements' => [$dep1],
//            ],
//        ];
//    }


    #[PostMapping("/hub/evenements/archiver")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    /**
     * @param Publication $evenement
     */
    public function archiverEvenement(): void
    {
        try {
            $id = trim((string)($_POST['id'] ?? ''));
            if ($id === '') {
                Session::getInstance()->flash_warning("Identifiant de publication d'événement invalide.");
                $this->redirect('hub', 'evenements');
            }
            $evenement = $this->evenementRepository->findByPrimaryKey($id);
            $evenement->setEtatPublication(EtatPublication::FERME);
            $this->evenementRepository->update($evenement);
            Session::getInstance()->flash_info("L'événement a été archivé");
        } catch (\Throwable $e) {
            Session::getInstance()->set("erreur_modale_evenement", $e->getMessage());
        }
        $this->redirect("hub", "evenements");
    }


    #[PostMapping("/evenements/supprimer")]
    #[AdminOnly]
    public function supprimerEvenement(): void
    {
    try {
        $id = trim((string)($_POST['id'] ?? ''));
        $evenement = $this->evenementRepository->findByPrimaryKey($id);
        $this->evenementRepository->delete($evenement);
        Session::getInstance()->flash_info("L'événement a été supprimé");
    } catch (\Throwable $e) {
        Session::getInstance()->set("erreur_modale_evenement", $e->getMessage());
    }
    $this->redirect("hub", "evenements");
    }


    #[GetMapping("/hub/evenements")]
    #[All_Is_Granted]
    public function affichageEvenement(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $parPage = max(1, (int)($_GET['parPage'] ?? 10));
        $sort = isset($_GET['tri']) && (string)$_GET['tri'] !== '' ? (string)$_GET['tri'] : 'titre';
        $direction = isset($_GET['ordre']) && (string)$_GET['ordre'] !== '' ? (string)$_GET['ordre'] : 'ASC';

        $filters = [
            'recherche' => $_GET['recherche'] ?? null,
            'type' => $_GET['type'] ?? null,
        ];

        /** @var array<string, array<string, mixed>> $whereCriteria */
        $whereCriteria = is_array($_GET['where'] ?? null) ? $_GET['where'] : [];

        try {
            $id = Session::getInstance()->getFromUser("id");
            $role = Session::getInstance()->getFromUser("role");
            $list_target = (string)Session::getInstance()->getOrNull("key_list_target") ?? null;

            $resultat = $this->eventListService->recupererListe(
                page: $page,
                parPage: $parPage,
                filters: $filters,
                sort: $sort,
                direction: $direction,
                whereCriteria: $whereCriteria,
                role: $role,
                currentUserId: $id,
            );


            Session::getInstance()->setReturnButton($resultat->button);
            Session::getInstance()->setFallBack($resultat->fallback);

            $typesEvenements = [];
            foreach (TypeEvenement::cases() as $case) {
                $typesEvenements[$case->value] = $case->value;
            }

            $departements = $this->departementService->getDepartements();

            self::afficherVue($resultat->view, [
                'titre' => $resultat->title,
                'evenements' => $resultat->evenements,
                'totalEvenements' => $resultat->totalEvenements,
                'page' => $resultat->pageActuelle,
                'parPage' => $resultat->parPage,
                'totalPages' => $resultat->totalPages,
                'whereCriteria' => $resultat->whereCriteria,
                'typesEvenements' => $typesEvenements,
                'departements' => $departements,
            ]);
        } catch (DataNotFoundException|\Exception $exception) {
            Session::getInstance()->flash_warning($exception->getMessage());
            $this->redirect("hub", "index");
        }
    }

}