<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Attributes\routeur\RequireActif;
use WebApp\Exceptions\ArchiveException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\DoubleInscriptionException;
use WebApp\Exceptions\SuspensionException;
use WebApp\Lib\Session;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\CandidatureFormDto;
use WebApp\Services\CandidatureService;
use WebApp\Services\DepartementService;
use WebApp\Services\ParcoursService;
use WebApp\Services\UrlService;
use WebApp\Validator\Hydrator\FormHydrator;

#[Controler]
class ControleurCandidature extends Controleur
{
    private ControleurErreur $erreur;

    function __construct(
        private CandidatureService $candidatureService,
        private DepartementService $departementService,
        private ParcoursService $parcoursService,
        private FormHydrator $hydrator
    ) {
        $this->erreur = new ControleurErreur($this->getLayout());
    }

    protected function getLayout(): string
    {
        return 'layout.php';
    }

    #[GetMapping("/candidature/formulaire")]
    public function afficherFormulaire(): void
    {
        $erreurs = Session::getInstance()->getOrNull('erreurs_formulaire') ?? [];
        $anciennesValeurs = Session::getInstance()->getOrNull('oldCandidature') ?? new CandidatureFormDto();

        Session::getInstance()->unset('oldCandidature');
        Session::getInstance()->unset('erreurs_formulaire');

        $this->afficherVue('candidature/candidature.php', [
            'titre' => 'Candidature Spontanée',
            'listeDepartementsJson' => $this->departementService->getDepartements(),
            'listeDiplomesJson' => json_encode($this->parcoursService->getDiplomesParDepartement(), JSON_HEX_APOS | JSON_HEX_QUOT),
            'listeParcoursJson' => json_encode($this->parcoursService->getParcoursParDiplome(), JSON_HEX_APOS | JSON_HEX_QUOT),
            'erreurs' => $erreurs,
            'oldCandidature' => $anciennesValeurs
        ]);
    }

    #[GetMapping("/candidature/confirmation")]
    public function afficherConfirmation(): void
    {
        if (!Session::getInstance()->exists("candidature_soumise") || Session::getInstance()->getOrNull("candidature_soumise") !== true) {
            Session::getInstance()->flash_warning("Veuillez soumettre une candidature pour atteindre cette page");
            $this->redirect("authentification", "connexion");
        }
        Session::getInstance()->unset("candidature_soumise");
        $this->afficherVue('candidature/confirmationCandidature.php', [
            'titre' => 'Candidature en attente'
        ]);
    }

    #[PostMapping("/candidature/confirmer")]
    public function envoyerCandidature(): void
    {
        $candidatureForm = $this->hydrator->hydrate(CandidatureFormDto::class, $_POST);

        try {
            $dto = $this->candidatureService->traiterValidationCandidature($candidatureForm);
            $this->candidatureService->envoyerMailEtSauvegarder($dto);

            Session::getInstance()->set("candidature_soumise", true);
            $this->redirect("candidature", "confirmation");
        } catch (DoubleInscriptionException|ArchiveException $e) {
            Session::getInstance()->flash_info($e->getMessage());
            $this->redirectToConnexionPage();
        } catch (SuspensionException|DataNotFoundException $e) {
            Session::getInstance()->flash_warning($e->getMessage());
            $this->redirectToConnexionPage();
        } catch (CandidatureException $e) {
            Session::getInstance()->set('erreurs_formulaire', $e->erreurs);
            Session::getInstance()->set('oldCandidature', $candidatureForm);
            $this->redirect("candidature", "formulaire");
        } catch (\Exception $e) {
            Session::getInstance()->set('erreurs_formulaire', ['global' => $e->getMessage()]);
            Session::getInstance()->set('oldCandidature', $candidatureForm);
            $this->redirect("candidature", "formulaire");
        }
    }

    #[GetMapping("/candidature/suivie")]
    public function suivre(): void
    {
        $token = $_GET['token'] ?? '';
        try {
            $candidature = $this->candidatureService->suivre($token);
            $this->afficherVue(
                cheminVue: 'candidature/suivie.php',
                parametres: ["titre" => "Suivi de candidature", "candidature" => $candidature]
            );
        } catch (\Exception $e) {
            $this->erreur->notFound($e->getMessage());
        }
    }

    #[GetMapping("/candidature/verifierMail")]
    public function verifierMail(): void
    {
        $nonce = $_GET['nonce'] ?? '';
        try {
            $candidature = $this->candidatureService->verifierMail($nonce);
            $this->afficherVue(
                cheminVue: 'candidature/verifierMail.php',
                parametres: ["titre" => "Verification Mail"]
            );
        } catch (\Exception $e) {
            $this->erreur->notFound($e->getMessage());
        }
    }

    #[PostMapping("/candidature/fusionner")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    #[RequireActif]
    public function fusionnerDoublon(): void
    {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            Session::getInstance()->flash_warning("Identifiant de candidature invalide.");
            $this->redirect("revision", "candidatures");
        }

        try {
            $this->candidatureService->fusionnerDoublon($id);
            Session::getInstance()->flash_success("Le diplôme a bien été fusionné avec la fiche Alumni existante.");
        } catch (\Exception $e) {
            Session::getInstance()->flash_error($e->getMessage());
        }
        $this->redirect("revision", "candidatures");
    }

    #[PostMapping("/candidature/creer-distinct")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    #[RequireActif]
    public function creerFicheDistincte(): void
    {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) {
            Session::getInstance()->flash_warning("Identifiant de candidature invalide.");
            $this->redirect("revision", "candidatures");
        }

        try {
            $this->candidatureService->creerFicheDistincte($id);
            Session::getInstance()->flash_success("Une nouvelle fiche Alumni distincte a été créée et l'invitation a été envoyée.");
        } catch (\Exception $e) {
            Session::getInstance()->flash_error("Erreur lors de la création de la fiche distincte : " . $e->getMessage());
        }
        $this->redirect("revision", "candidatures");
    }
}