<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\AdminOnly;
use WebApp\Attributes\routeur\All_Is_Granted;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatEvenement;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\enum\TypeEvenement;
use WebApp\Services\DepartementService;

#[Controler]
#[All_Is_Granted]
#[RequireActif]
class ControleurEvenement extends Controleur
{


    public function __construct(
        private DepartementService $departementService,
        private EvenementService $evenementService,
    ) {}

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    #[GetMapping("/hub/evenements")]
    public function afficherEvenements(): void
    {
        $pageActuelle = max(1, (int)($_GET['page'] ?? 1));
        $parPage = max(1, (int)($_GET['parPage'] ?? 6));
        $recherche = trim((string)($_GET['recherche'] ?? ''));
        $filtreDepartement = trim((string)($_GET['departement'] ?? ''));
        $filtreType = trim((string)($_GET['type'] ?? ''));

        $departements = $this->departementService->getDepartements();
        $typesEvenements = [
            'Table ronde'  => 'Table ronde',
            'Conférence'   => 'Conférence',
            'Intervention' => 'Intervention',
            'Forum'        => 'Forum / Rencontre',
        ];

        // TODO : remplacer par l'appel au futur EvenementService / EvenementRepository
        $tousLesEvenements = $this->getEvenementsTemporaires($departements);

        $evenementsFiltres = array_values(array_filter($tousLesEvenements, function (array $event) use ($recherche, $filtreDepartement, $filtreType): bool {
            if ($recherche !== '') {
                $texte = mb_strtolower($event['titre'] . ' ' . $event['description'] . ' ' . $event['auteur'], 'UTF-8');
                if (!str_contains($texte, mb_strtolower($recherche, 'UTF-8'))) {
                    return false;
                }
            }

            if ($filtreDepartement !== '') {
                if ($filtreDepartement === 'GLOBAL') {
                    if (!empty($event['departements'])) {
                        return false;
                    }
                } elseif (!in_array($filtreDepartement, $event['departements'], true)) {
                    return false;
                }
            }

            if ($filtreType !== '' && $event['type'] !== $filtreType) {
                return false;
            }

            return true;
        }));

        $totalEvenements = count($evenementsFiltres);
        $totalPages = max(1, (int)ceil($totalEvenements / $parPage));
        $pageActuelle = min($pageActuelle, $totalPages);
        $offset = ($pageActuelle - 1) * $parPage;
        $evenementsPage = array_slice($evenementsFiltres, $offset, $parPage);
        $this->afficherVue('evenement/liste.php', [
            'titre' => "Publications d'événements",
            'evenements' => $evenementsPage,
            'totalEvenements' => $totalEvenements,
            'departements' => $departements,
            'typesEvenements' => $typesEvenements,
        ]);

    }

    #[GetMapping("/hub/evenements/formulaire")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    public function afficherFormulaireCreationEvenement(): void
    {
        //Donner un arttibut pour les erreurs du nom errors
        $type = TypeEvenement::cases();
        $this->afficherVue('evenement/creer.php', [
            'titre' => "Creer un événement",
            'type' => $type,
        ]);
    }

    #[PostMapping("/hub/evenements/creation")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    public function creerEvenement(): void {
        //On récupère toutes les infos passées dans le $_POST
        //les noms des éléments : $_POST['titre'], $_POST['type'], $_POST['dateDebut'], $_POST['dateFin'] et $_POST['contenu'] et $_POST['afficheEvenement']
        //dateDebut est obligatoirement supérieure à la date actuelle
        //Il faut vérifier que dateFin>dateDebut

    }



    /**
     * Jeu de données temporaires pour valider l'UI avant le branchement du back-end.
     * @param array<string, string> $departements
     * @return array<int, array<string, mixed>>
     */
    private function getEvenementsTemporaires(array $departements): array
    {
        $codesDep = array_keys($departements);
        $dep1 = $codesDep[0] ?? 'INFO';
        $dep2 = $codesDep[1] ?? $dep1;
        $labelDep1 = $departements[$dep1] ?? $dep1;
        $labelDep2 = $departements[$dep2] ?? $dep2;

        return [
            [
                'id' => 'evt-1',
                'titre' => 'Forum Entreprises & Alternance de l\'IUT',
                'description' => "Le PREA organise la rencontre annuelle entre nos anciens diplômés, les entreprises partenaires et les étudiants de BUT. Venez présenter votre parcours, échanger sur vos métiers et rencontrer les futurs alternants sur le campus de Montpellier.",
                'type' => 'Forum',
                'etat' => 'ouvert',
                'datePublication' => '2026-11-18',
                'dateDebut' => '2026-12-10 09:00',
                'dateFin' => '2026-12-10 17:00',
                'auteur' => 'PREA — IUT Montpellier-Sète',
                'departements' => [],
            ],
            [
                'id' => 'evt-2',
                'titre' => 'Table ronde : Métiers et débouchés après le BUT',
                'description' => "Nous invitons nos anciens étudiants à venir témoigner devant les promotions actuelles sur leur insertion professionnelle, les poursuites d'études en école d'ingénieurs ou master, et les compétences clés recherchées aujourd'hui.",
                'type' => 'Table ronde',
                'etat' => 'ouvert',
                'datePublication' => '2026-11-15',
                'dateDebut' => '2026-12-04 14:00',
                'dateFin' => '2026-12-04 16:30',
                'auteur' => 'Département ' . $labelDep1,
                'departements' => [$dep1],
            ],
            [
                'id' => 'evt-3',
                'titre' => 'Conférence : Retour d\'expérience sur l\'entrepreneuriat',
                'description' => "Deux alumni ayant créé leur entreprise moins de 3 ans après leur diplôme partagent leurs conseils, les aides disponibles et les défis rencontrés au lancement de leur activité.",
                'type' => 'Conférence',
                'etat' => 'ouvert',
                'datePublication' => '2026-11-12',
                'dateDebut' => '2026-12-18 18:00',
                'dateFin' => '2026-12-18 20:00',
                'auteur' => 'PREA — IUT Montpellier-Sète',
                'departements' => array_values(array_unique([$dep1, $dep2])),
            ],
            [
                'id' => 'evt-4',
                'titre' => 'Intervention en cours : Préparation aux entretiens techniques',
                'description' => "Atelier pratique encadré par des anciens diplômés pour aider les étudiants de 3e année à préparer leur CV, leur portfolio et leurs entretiens d'embauche pour le stage de fin d'études.",
                'type' => 'Intervention',
                'etat' => 'ouvert',
                'datePublication' => '2026-11-10',
                'dateDebut' => '2027-01-15 10:00',
                'dateFin' => '2027-01-15 12:00',
                'auteur' => 'Département ' . $labelDep2,
                'departements' => [$dep2],
            ],
            [
                'id' => 'evt-5',
                'titre' => 'Soirée de rentrée du réseau Alumni',
                'description' => "Moment convivial de retrouvailles entre diplômés de toutes les promotions pour lancer l'année universitaire et découvrir les projets du réseau.",
                'type' => 'Forum',
                'etat' => 'expiré',
                'datePublication' => '2026-09-20',
                'dateDebut' => '2026-10-15 18:30',
                'dateFin' => '2026-10-15 21:30',
                'auteur' => 'PREA — IUT Montpellier-Sète',
                'departements' => [],
            ],
        ];
    }

    #[PostMapping("/evenements/archiver")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    public function archiverEvenement(): void
    {
        try {
            $this->evenementService->gererDemande($_POST['id'], EtatEvenement::ARCHIVER);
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
        $this->evenementService->deleteById($_POST['id']);
        Session::getInstance()->flash_info("L'événement a été supprimé");
    } catch (\Throwable $e) {
        Session::getInstance()->set("erreur_modale_evenement", $e->getMessage());
    }
    $this->redirect("hub", "evenements");
    }

}