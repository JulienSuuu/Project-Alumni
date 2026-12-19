<?php

namespace WebApp\Controlleur;

use DateTime;
use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Lib\Session;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\entity\publication\builder\BuilderOffre;
use WebApp\Modele\DataObject\entity\publication\Offre;
use WebApp\Modele\DataObject\enum\EtatPublication;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\enum\TypeOffre;
use WebApp\Modele\Repository\publication\OffreRepository;
use WebApp\Services\DepartementService;

#[Controler]
#[All_Is_Granted]
#[RequireActif]
class ControleurOffre extends Controleur
{
    public function __construct(
        private DepartementService $departementService,
        private OffreRepository $offreRepository,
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
        $onglet = (($_GET['onglet'] ?? '') === 'archivees') ? 'archivees' : 'actives';

        $idConnecte = (string)(Session::getInstance()->getOrNullFromUser('id') ?? '');
        $role = Session::getInstance()->getOrNullFromUser('role');
        $estAlumni = in_array($role, [Role::Alumni, Role::Alumni->value], true);
        $estAdmin = in_array($role, [Role::AdminSystem, Role::AdminSystem->value], true);
        $peutCreerOffre = $estAlumni;
        $peutSupprimerOffre = $estAlumni || $estAdmin;

        $departements = $this->departementService->getDepartements();
        $typesOffres = TypeOffre::forSelect();
        $niveaux = $this->getNiveauxRecherches();

        // Récupération depuis PostgreSQL : uniquement les offres de l'alumni connecté (ou toutes pour Admin/PREA/Département)
        $toutesLesOffres = $this->offreRepository->findAllByAlumni($estAlumni ? $idConnecte : null);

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

                if ($filtreType !== '') {
                    $filtreTypeLower = mb_strtolower($filtreType, 'UTF-8');
                    $matchType = mb_strtolower((string)($offre['typeValue'] ?? ''), 'UTF-8') === $filtreTypeLower
                        || mb_strtolower((string)$offre['type'], 'UTF-8') === $filtreTypeLower;
                    if (!$matchType) {
                        return false;
                    }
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

        $offresActives = [];
        $offresArchivees = [];
        foreach ($offresFiltrees as $offre) {
            $etatOffre = mb_strtolower((string)($offre['etat'] ?? 'ouverte'), 'UTF-8');
            if ($etatOffre === 'ouverte' || $etatOffre === 'ouvert') {
                $offresActives[] = $offre;
            } else {
                $offresArchivees[] = $offre;
            }
        }

        $listeCourante = ($onglet === 'archivees') ? $offresArchivees : $offresActives;

        $totalOffres = count($listeCourante);
        $totalPages = max(1, (int)ceil($totalOffres / $parPage));
        $pageActuelle = min($pageActuelle, $totalPages);
        $offset = ($pageActuelle - 1) * $parPage;
        $offresPage = array_slice($listeCourante, $offset, $parPage);

        $this->afficherVue('offre/liste.php', [
            'titre'              => $estAlumni ? 'Mes offres déposées' : 'Catalogue des offres',
            'offres'             => $offresPage,
            'totalOffres'        => $totalOffres,
            'nbActives'          => count($offresActives),
            'nbArchivees'        => count($offresArchivees),
            'onglet'             => $onglet,
            'estAlumni'          => $estAlumni,
            'peutCreerOffre'     => $peutCreerOffre,
            'peutSupprimerOffre' => $peutSupprimerOffre,
            'departements'       => $departements,
            'typesOffres'        => $typesOffres,
            'niveaux'            => $niveaux,
            'page' => $pageActuelle,
            'parPage' => $parPage,
            'totalPages' => $totalPages
        ]);
    }

    #[PostMapping("/hub/offres/supprimer")]
    #[Is_Granted([Role::Alumni, Role::AdminSystem])]
    public function supprimerOffre(): void
    {
        $id = trim((string)($_POST['id'] ?? ''));
        if ($id === '') {
            Session::getInstance()->flash_warning("Identifiant de l'offre invalide.");
            $this->redirect('hub', 'offres');
        }

        $idConnecte = (string)(Session::getInstance()->getOrNullFromUser('id') ?? '');
        $role = Session::getInstance()->getOrNullFromUser('role');
        $estAlumni = in_array($role, [Role::Alumni, Role::Alumni->value], true);

        try {
            $this->offreRepository->archiverOffre($id, $estAlumni ? $idConnecte : null);
            Session::getInstance()->flash_success("L'offre a bien été clôturée et rangée parmi les offres archivées.");
        } catch (\Throwable) {
            Session::getInstance()->flash_error("Une erreur est survenue lors de la clôture de l'offre.");
        }

        $this->redirect('hub', 'offres');
    }

    #[GetMapping("/hub/offres/formulaire")]
    #[Is_Granted([Role::Alumni])]
    public function afficherFormulaireCreation(): void
    {
        $oldData = Session::getInstance()->popOrNull('old_offre') ?? [];
        $errors = Session::getInstance()->popOrNull('erreurs_offre') ?? [];

        $this->afficherVue('offre/creer.php', [
            'titre'        => 'Déposer une offre',
            'typesOffres'  => TypeOffre::cases(),
            'niveaux'      => $this->getNiveauxRecherches(),
            'departements' => $this->departementService->getDepartements(),
            'oldData'      => $oldData,
            'errors'       => $errors,
        ]);
    }

    #[PostMapping("/hub/offres/creation")]
    #[Is_Granted([Role::Alumni])]
    public function creerOffre(): void
    {
        $titre = trim((string)($_POST['titre'] ?? ''));
        $type = trim(strtolower((string)($_POST['type'] ?? '')));
        $entreprise = trim((string)($_POST['nomEntrepriseRecrutante'] ?? ''));
        $localisation = trim((string)($_POST['localisation'] ?? ''));
        $niveau = trim((string)($_POST['niveauRecherche'] ?? ''));
        $motsCles = trim((string)($_POST['motsCles'] ?? ''));
        $dateDebut = trim((string)($_POST['dateDebut'] ?? ''));
        $dateFin = trim((string)($_POST['dateFin'] ?? ''));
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
        $typeOffreEnum = TypeOffre::tryFrom($type);
        if ($typeOffreEnum === null) {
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

        $niveauInt = match ($niveau) {
            'BUT 1'   => 1,
            'BUT 2'   => 2,
            'BUT 3'   => 3,
            'Diplômé' => 4,
            default   => 3,
        };

        $idConnecte = (string)(Session::getInstance()->getOrNullFromUser('id') ?? '');
        $role = Session::getInstance()->getOrNullFromUser('role');
        $estAlumni = in_array($role, [Role::Alumni, Role::Alumni->value], true);

        // Pour respecter CHECK (datefin >= datedebut) dans la table publications
        $dateFinPublication = ($tsFin >= $tsDebut) ? new DateTime($dateFin) : new DateTime($dateDebut);

        try {
            /** @var Offre $nouvelleOffre */
            $nouvelleOffre = (new BuilderOffre())
                ->setId(UuidGenerator::guidv4())
                ->setTitre($titre)
                ->setContenu($description)
                ->setDatePublication(new DateTime($aujourdhui))
                ->setDateDebut(new DateTime($dateDebut))
                ->setDateFin($dateFinPublication)
                ->setDateExpiration(new DateTime($dateFin))
                ->setAffiche($nomFichierPdf)
                ->setIdCreateur($idConnecte)
                ->setNomEntrepriseRecrutante($entreprise)
                ->setLocalisation($localisation)
                ->setNiveauRecherche($niveauInt)
                ->setMotsCles($motsCles !== '' ? $motsCles : null)
                ->setTypeOffre($typeOffreEnum)
                ->setDepartements($departementsCibles)
                ->build();

            $this->offreRepository->save($nouvelleOffre);

            Session::getInstance()->flash_success("Votre offre « {$titre} » a bien été enregistrée et apparaît dans vos offres en cours.");
            $this->redirect('hub', 'offres');
        } catch (\Throwable $e) {
            Session::getInstance()->set('erreurs_offre', ['global' => "Erreur lors de l'enregistrement de l'offre en base de données."]);
            Session::getInstance()->set('old_offre', $_POST);
            $this->redirect('hub', 'offres/formulaire');
        }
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
                'titre'            => (string)($of['titre'] ?? ''),
                'entreprise'       => (string)($of['nomEntrepriseRecrutante'] ?? ''),
                'localisation'     => (string)($of['localisation'] ?? ''),
                'type'             => (string)($of['typeValue'] ?? $of['type'] ?? ''),
                'niveau'           => (string)($of['niveauRecherche'] ?? ''),
                'date_debut'       => substr((string)($of['dateDebut'] ?? ''), 0, 10),
                'date_fin'         => substr((string)($of['dateFin'] ?? ''), 0, 10),
                'date_publication' => substr((string)($of['datePublication'] ?? ''), 0, 10),
                default            => (string)($of[$field] ?? ''),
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
                    'equals'     => array_any($cleanList, fn(string $c) => str_contains($valOffre, $c)),
                    'not_equals' => !array_any($cleanList, fn(string $c) => str_contains($valOffre, $c)),
                    'inf'        => array_any($cleanList, fn(string $c) => $valOffre < $c),
                    'sup'        => array_any($cleanList, fn(string $c) => $valOffre > $c),
                    default      => true,
                };

                if (!$ok) {
                    return false;
                }
            }
        }

        return true;
    }
}