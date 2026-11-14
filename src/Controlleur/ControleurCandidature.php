<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Exceptions\ArchiveException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Exceptions\DoubleInscriptionException;
use WebApp\Exceptions\SuspensionException;
use WebApp\Lib\Session;
use WebApp\Lib\VerificationEmail;
use WebApp\Services\CandidatureService;
use WebApp\Services\ParcoursService;
use WebApp\Services\UrlService;

#[Controler]
class ControleurCandidature extends Controleur
{

    private ControleurErreur $erreur;


    function __construct(
        private CandidatureService $candidatureService,
        private ParcoursService $parcoursService,
    )
    {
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
        $anciennesValeurs = Session::getInstance()->getOrNull('anciennes_valeurs') ?? [];

        Session::getInstance()->unset('anciennes_valeurs');
        Session::getInstance()->unset('erreurs_formulaire');


        $this->afficherVue('candidature/candidature.php', [
            'titre' => 'Candidature Spontanée',
            'listeDiplomesJson' => json_encode($this->parcoursService->getDiplomesParDepartement()),
            'listeParcoursJson' => json_encode($this->parcoursService->getParcoursParDiplome()),
            'erreurs' => $erreurs,
            'anciennesValeurs' => $anciennesValeurs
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

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dateNaissance = trim($_POST['dateNaissance'] ?? '');
        $numEtudiant = trim($_POST['numEtudiant'] ?? '');
        $departement = trim($_POST['departement'] ?? '');
        $diplome = trim($_POST['diplome'] ?? '');
        $parcoursChoisi = trim($_POST['parcours'] ?? '');
        $anneeObtention = trim($_POST['anneeObtention'] ?? '');
        $nonce = VerificationEmail::createNonce();

        $anciennesValeurs = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'dateNaissance' => $dateNaissance,
            'numEtudiant' => $numEtudiant,
            'departement' => $departement,
            'diplome' => $diplome,
            'parcours' => $parcoursChoisi,
            'anneeObtention' => $anneeObtention,
            'nonce' => $nonce
        ];

        try {
            $dto = $this->candidatureService->verifier($anciennesValeurs);
            $this->candidatureService->envoyerMailEtSauvegarder($dto);
            Session::getInstance()->set("candidature_soumise", true);
            $this->redirect("candidature", "confirmation");
        }
        catch (DoubleInscriptionException|ArchiveException $e) {
            Session::getInstance()->flash_info($e->getMessage());
            $this->redirectToConnexionPage();
        }
        catch (SuspensionException $e) {
            Session::getInstance()->flash_warning($e->getMessage());
            $this->redirectToConnexionPage();
        }
        catch (CandidatureException $e){
            Session::getInstance()->set('erreurs_formulaire', $e->erreurs);
            Session::getInstance()->set('anciennes_valeurs', $anciennesValeurs);
            $this->redirect("candidature", "formulaire");
        }
        catch (\Exception $e){
            Session::getInstance()->set('erreurs_formulaire', ['global' => "Une erreur interne est survenue lors de l'enregistrement de votre candidature."]);
            Session::getInstance()->set('anciennes_valeurs', $anciennesValeurs);

            $this->redirect("candidature", "formulaire");
        }

    }

    #[GetMapping("/candidature/suivie")]
    public function suivre() : void {
        $token = $_GET['token'] ?? '';
        try {
            $candidature = $this->candidatureService->suivre($token);
            $this->afficherVue(
                cheminVue: 'candidature/suivie.php',
                parametres: ["titre" => "Suivi de candidature", "candidature" => $candidature]
            );
        }catch (\Exception $e){$this->erreur->notFound($e->getMessage());}
    }
}