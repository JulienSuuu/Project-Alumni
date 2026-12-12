<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\enum\TypeOffre;
use WebApp\Services\DepartementService;

#[Controler]
#[All_Is_Granted]
#[RequireActif]
class ControleurOffre extends Controleur
{
    public function __construct(
        private DepartementService $departementService
    ) {}

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/hub/offres")]
    public function afficherOffres(): void
    {
        $pageActuelle = max(1, (int)($_GET['page'] ?? 1));
        $parPage = max(1, (int)($_GET['parPage'] ?? 6));
        $recherche = trim((string)($_GET['recherche'] ?? ''));
        $filtreType = trim((string)($_GET['type'] ?? ''));
        $filtreNiveau = trim((string)($_GET['niveau'] ?? ''));
        $where = is_array($_GET['where'] ?? null) ? $_GET['where'] : [];

        $role = Session::getInstance()->getOrNullFromUser('role');
        $estAlumni = in_array($role, [Role::Alumni, Role::Alumni->value], true);
        $estAdmin = in_array($role, [Role::AdminSystem, Role::AdminSystem->value], true);
        $peutCreerOffre = $estAlumni || $estAdmin;

        $departements = $this->departementService->getDepartements();
        $typesOffres = TypeOffre::forSelect();
        $niveaux = $this->getNiveauxRecherches();

        // TODO : remplacer par l'appel au futur OffreRepository
        $offresCreeesSession = Session::getInstance()->getOrNull('offres_creees_demo') ?? [];
        $toutesLesOffres = array_merge($offresCreeesSession, $this->getOffresTemporaires($departements));

        $offresFiltrees = array_values(array_filter(
            $toutesLesOffres,
            function (array $offre) use ($recherche, $filtreType, $filtreNiveau, $where): bool {
                if ($recherche !== '') {
                    $texte = mb_strtolower(
                        $offre['titre'] . ' ' . $offre['nomEntrepriseRecrutante'] . ' ' . $offre['localisation'] . ' ' . $offre['description'] . ' ' . $offre['motsCles'],
                        'UTF-8'
                    );
                    if (!str_contains($texte, mb_strtolower($recherche, 'UTF-8'))) {
                        return false;
                    }
                }

                if ($filtreType !== '' && mb_strtolower($offre['type'], 'UTF-8') !== mb_strtolower($filtreType, 'UTF-8')) {
                    return false;
                }

                if ($filtreNiveau !== '' && mb_strtolower($offre['niveauRecherche'], 'UTF-8') !== mb_strtolower($filtreNiveau, 'UTF-8')) {
                    return false;
                }

                if (!empty($where) && !$this->verifierCriteresWhere($offre, $where)) {
                    return false;
                }

                return true;
            }
        ));

        $totalOffres = count($offresFiltrees);
        $totalPages = max(1, (int)ceil($totalOffres / $parPage));
        $pageActuelle = min($pageActuelle, $totalPages);
        $offset = ($pageActuelle - 1) * $parPage;
        $offresPage = array_slice($offresFiltrees, $offset, $parPage);

        $this->afficherVue('offre/liste.php', [
            'titre' => $estAlumni ? 'Mes offres déposées' : 'Catalogue des offres',
            'offres' => $offresPage,
            'totalOffres' => $totalOffres,
            'estAlumni' => $estAlumni,
            'peutCreerOffre' => $peutCreerOffre,
            'departements' => $departements,
            'typesOffres' => $typesOffres,
            'niveaux' => $niveaux,
        ]);
    }

    #[GetMapping("/hub/offres/formulaire")]
    #[Is_Granted([Role::Alumni, Role::AdminSystem])]
    public function afficherFormulaireCreation(): void
    {
        $oldData = Session::getInstance()->popOrNull('old_offre') ?? [];
        $errors = Session::getInstance()->popOrNull('erreurs_offre') ?? [];

        $this->afficherVue('offre/creer.php', [
            'titre' => 'Déposer une offre',
            'typesOffres' => TypeOffre::cases(),
            'niveaux' => $this->getNiveauxRecherches(),
            'departements' => $this->departementService->getDepartements(),
            'oldData' => $oldData,
            'errors' => $errors,
        ]);
    }

    #[PostMapping("/hub/offres/creation")]
    #[Is_Granted([Role::Alumni, Role::AdminSystem])]
    public function creerOffre(): void
    {
        $titre = trim((string)($_POST['titre'] ?? ''));
        $type = trim((string)($_POST['type'] ?? ''));
        $entreprise = trim((string)($_POST['nomEntrepriseRecrutante'] ?? ''));
        $localisation = trim((string)($_POST['localisation'] ?? ''));
        $niveau = trim((string)($_POST['niveauRecherche'] ?? ''));
        $motsCles = trim((string)($_POST['motsCles'] ?? ''));
        $dateDebut = trim((string)($_POST['dateDebut'] ?? ''));
        $dateFin = trim((string)($_POST['dateFin'] ?? ''));
        $contact = trim((string)($_POST['contact'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $departementsCibles = is_array($_POST['departements'] ?? null) ? array_values($_POST['departements']) : [];

        $aujourdhui = date('Y-m-d');
        if ($dateFin === '') {
            $dateFin = date('Y-m-d', strtotime('+60 days'));
        }

        $erreurs = [];

        if ($titre === '') {
            $erreurs['titre'] = "L'intitulé du poste est obligatoire.";
        }
        if (TypeOffre::tryFrom($type) === null) {
            $erreurs['type'] = "Veuillez sélectionner un type d'offre valide.";
        }
        if ($entreprise === '') {
            $erreurs['nomEntrepriseRecrutante'] = "Le nom de l'entreprise est obligatoire.";
        }
        if ($localisation === '') {
            $erreurs['localisation'] = "La localisation du poste est obligatoire.";
        }
        if ($niveau === '' || !isset($this->getNiveauxRecherches()[$niveau])) {
            $erreurs['niveauRecherche'] = "Veuillez sélectionner un niveau recherché / prérequis.";
        }
        if (empty($departementsCibles)) {
            $erreurs['departements'] = "Veuillez cibler au moins un département de l'IUT.";
        }
        if ($description === '') {
            $erreurs['description'] = "Le texte de présentation de l'offre est obligatoire.";
        }

        // Vérification de la validité des dates au moment de la création
        $tsDebut = strtotime($dateDebut);
        $tsFin = strtotime($dateFin);
        $tsAujourdhui = strtotime($aujourdhui);

        if ($dateDebut === '' || $tsDebut === false) {
            $erreurs['dateDebut'] = "La date de début souhaitée est invalide.";
        } elseif ($tsDebut < $tsAujourdhui) {
            $erreurs['dateDebut'] = "La date de début souhaitée ne peut pas être antérieure à aujourd'hui.";
        }

        if ($tsFin === false) {
            $erreurs['dateFin'] = "La date de fin de validité est invalide.";
        } elseif ($tsFin < $tsAujourdhui) {
            $erreurs['dateFin'] = "La date de fin de validité ne peut pas être déjà dépassée.";
        }

        $nomFichierPdf = null;
        if (!empty($_FILES['fichierPDF']['name'])) {
            $ext = strtolower(pathinfo((string)$_FILES['fichierPDF']['name'], PATHINFO_EXTENSION));
            if ($ext !== 'pdf') {
                $erreurs['fichierPDF'] = "La fiche de poste doit obligatoirement être au format PDF.";
            } else {
                $nomFichierPdf = basename((string)$_FILES['fichierPDF']['name']);
            }
        }

        if (!empty($erreurs)) {
            Session::getInstance()->set('erreurs_offre', $erreurs);
            Session::getInstance()->set('old_offre', $_POST);
            $this->redirect('hub', 'offres/formulaire');
        }

        // TODO : remplacer par l'appel au futur OffreService::creer(...)
        $emailAuteur = (string)(Session::getInstance()->getOrNullFromUser('mail') ?? 'alumni@etu.umontpellier.fr');
        $nouvelleOffre = [
            'id' => 'off-' . uniqid(),
            'titre' => $titre,
            'type' => $type,
            'etat' => 'ouverte',
            'nomEntrepriseRecrutante' => $entreprise,
            'localisation' => $localisation,
            'niveauRecherche' => $niveau,
            'motsCles' => $motsCles,
            'datePublication' => $aujourdhui,
            'dateDebut' => $dateDebut,
            'dateFin' => $dateFin,
            'contact' => $contact !== '' ? $contact : $emailAuteur,
            'description' => $description,
            'fichierPDF' => $nomFichierPdf,
            'departements' => $departementsCibles,
            'auteur' => $emailAuteur,
        ];

        $offresSession = Session::getInstance()->getOrNull('offres_creees_demo') ?? [];
        array_unshift($offresSession, $nouvelleOffre);
        Session::getInstance()->set('offres_creees_demo', $offresSession);

        Session::getInstance()->flash_success("Votre offre « {$titre} » a bien été créée et ajoutée à vos offres en cours.");
        $this->redirect('hub', 'offres');
    }

    /**
     * @return array<string, string>
     */
    private function getNiveauxRecherches(): array
    {
        return [
            'BUT 1'   => 'BUT 1 (1re année)',
            'BUT 2'   => 'BUT 2 (2e année)',
            'BUT 3'   => 'BUT 3 (3e année)',
            'Diplômé' => 'Diplômé (BUT obtenu)',
        ];
    }

    /**
     * @param array<string, mixed> $offre
     * @param array<string, mixed> $where
     */
    private function verifierCriteresWhere(array $offre, array $where): bool
    {
        $mapChamp = static function (array $of, string $field): string {
            return match ($field) {
                'titre' => (string)($of['titre'] ?? ''),
                'entreprise' => (string)($of['nomEntrepriseRecrutante'] ?? ''),
                'localisation' => (string)($of['localisation'] ?? ''),
                'type' => (string)($of['type'] ?? ''),
                'niveau' => (string)($of['niveauRecherche'] ?? ''),
                'date_debut' => substr((string)($of['dateDebut'] ?? ''), 0, 10),
                'date_fin' => substr((string)($of['dateFin'] ?? ''), 0, 10),
                'date_publication' => substr((string)($of['datePublication'] ?? ''), 0, 10),
                default => (string)($of[$field] ?? ''),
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
                        if (is_scalar($val) && in_array((string)$val, $offre['departements'] ?? [], true)) {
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

                $valOffre = mb_strtolower($mapChamp($offre, (string)$field), 'UTF-8');

                if ($op === 'between' && is_array($values)) {
                    $mins = is_array($values['min'] ?? null) ? array_values($values['min']) : [];
                    $maxs = is_array($values['max'] ?? null) ? array_values($values['max']) : [];
                    $matchedRange = false;
                    $count = max(count($mins), count($maxs));
                    for ($i = 0; $i < $count; $i++) {
                        $min = mb_strtolower(trim((string)($mins[$i] ?? '')), 'UTF-8');
                        $max = mb_strtolower(trim((string)($maxs[$i] ?? '')), 'UTF-8');
                        if (($min === '' || $valOffre >= $min) && ($max === '' || $valOffre <= $max)) {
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
                    'equals' => array_any($cleanList, fn(string $c) => str_contains($valOffre, $c)),
                    'not_equals' => !array_any($cleanList, fn(string $c) => str_contains($valOffre, $c)),
                    'inf' => array_any($cleanList, fn(string $c) => $valOffre < $c),
                    'sup' => array_any($cleanList, fn(string $c) => $valOffre > $c),
                    default => true,
                };

                if (!$ok) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * @param array<string, string> $departements
     * @return array<int, array<string, mixed>>
     */
    private function getOffresTemporaires(array $departements): array
    {
        $codesDep = array_keys($departements);
        $dep1 = $codesDep[0] ?? 'INFO';
        $dep2 = $codesDep[1] ?? $dep1;

        return [
            [
                'id' => 'off-1',
                'titre' => 'Développeur Full-Stack PHP / TypeScript',
                'type' => TypeOffre::STAGE->value,
                'etat' => 'ouverte',
                'nomEntrepriseRecrutante' => 'Capgemini',
                'localisation' => 'Montpellier (34)',
                'niveauRecherche' => 'BUT 3',
                'motsCles' => 'PHP 8, PostgreSQL, Docker, Git',
                'datePublication' => '2026-11-18',
                'dateDebut' => '2027-02-01',
                'dateFin' => '2027-01-17',
                'contact' => 'recrutement-stage@capgemini.fr',
                'description' => "Au sein de notre pôle d'ingénierie logicielle à Montpellier, vous participerez à la conception et au développement d'une plateforme web interne. Prérequis : maîtrise de la programmation orientée objet en PHP, bases solides en SQL et travail en équipe Agile.",
                'fichierPDF' => 'fiche_stage_capgemini_2027.pdf',
                'departements' => [$dep1],
                'auteur' => 'Lucas Martin (Promo 2023)',
            ],
            [
                'id' => 'off-2',
                'titre' => 'Alternance Chargé(e) de Gestion & Analyse Financière',
                'type' => TypeOffre::ALTERNANCE->value,
                'etat' => 'ouverte',
                'nomEntrepriseRecrutante' => 'Sanofi',
                'localisation' => 'Montpellier (34)',
                'niveauRecherche' => 'BUT 2',
                'motsCles' => 'Contrôle de gestion, Excel, ERP, Reporting',
                'datePublication' => '2026-11-14',
                'dateDebut' => '2027-09-01',
                'dateFin' => '2027-01-13',
                'contact' => 'rh.alternance@sanofi.com',
                'description' => "Intégré(e) à la direction financière du site de Montpellier, vous accompagnerez le suivi budgétaire et l'élaboration des tableaux de bord mensuels. Prérequis : rigueur, maîtrise d'Excel et connaissances en comptabilité analytique.",
                'fichierPDF' => null,
                'departements' => [$dep2],
                'auteur' => 'Clara Bernard (Promo 2022)',
            ],
            [
                'id' => 'off-3',
                'titre' => 'Ingénieur DevOps & Cloud Junior (CDI)',
                'type' => TypeOffre::EMPLOI->value,
                'etat' => 'ouverte',
                'nomEntrepriseRecrutante' => 'Teads',
                'localisation' => 'Montpellier (34)',
                'niveauRecherche' => 'Diplômé',
                'motsCles' => 'Linux, CI/CD, GitLab, Docker, Cloud',
                'datePublication' => '2026-11-10',
                'dateDebut' => '2027-01-05',
                'dateFin' => '2027-01-09',
                'contact' => 'careers-montpellier@teads.tv',
                'description' => "Notre équipe infrastructure recherche un ancien diplômé de l'IUT pour renforcer l'automatisation de nos déploiements et la supervision de nos environnements conteneurisés.",
                'fichierPDF' => 'offre_devops_teads.pdf',
                'departements' => [$dep1],
                'auteur' => 'Thomas Roux (Promo 2021)',
            ],
        ];
    }
}