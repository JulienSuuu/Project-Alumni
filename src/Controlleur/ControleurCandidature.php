<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\PostMapping;
use WebApp\Exceptions\ArchiveException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Exceptions\DoubleInscriptionException;
use WebApp\Exceptions\SuspensionException;
use WebApp\Lib\Session;
use WebApp\Services\CandidatureService;
use WebApp\Services\ParcoursService;
use WebApp\Services\UrlService;

class ControleurCandidature extends Controleur
{

    private ControleurErreur $erreur;


    function __construct()
    {
        $this->erreur = new ControleurErreur($this->getLayout());
    }


    protected function getLayout(): string
    {
        return 'layout.php';
    }

    #[GetMapping("/candidature/formulaire")]
    public function afficherFormulaire(array $erreurs = [], array $anciennesValeurs = []): void
    {
        $this->afficherVue('candidature/candidature.php', [
            'titre' => 'Candidature Spontanée',
            'listeDiplomesJson' => json_encode(ParcoursService::getDiplomesParDepartement()),
            'listeParcoursJson' => json_encode(ParcoursService::getParcoursParDiplome()),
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

        $anciennesValeurs = [
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'dateNaissance' => $dateNaissance,
            'numEtudiant' => $numEtudiant,
            'departement' => $departement,
            'diplome' => $diplome,
            'parcours' => $parcoursChoisi,
            'anneeObtention' => $anneeObtention
        ];

        try {
            CandidatureService::verifier($anciennesValeurs);
            Session::getInstance()->set("candidature_soumise", true);
            $this->redirect("candidature", "confirmation");
        }
        catch (DoubleInscriptionException|ArchiveException $e) {
            Session::getInstance()->flash_info($e->getMessage());
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        }
        catch (SuspensionException $e) {
            Session::getInstance()->flash_warning($e->getMessage());
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        }
        catch (CandidatureException $e){
            $erreurs = $e->erreurs;
            $this->afficherFormulaire($erreurs, $anciennesValeurs);
        }
        catch (\Exception $e){
            $erreurs['global'] = "Une erreur interne est survenue lors de l'enregistrement de votre candidature.";
            $this->afficherFormulaire($erreurs, $anciennesValeurs);
        }

    }

    #[GetMapping("/candidature/suivie")]
    public function suivre() : void {
        $token = $_GET['token'] ?? '';
        try {
            $candidature = CandidatureService::suivre($token);
            $this->afficherVue(
                cheminVue: 'candidature/suivie.php',
                parametres: ["titre" => "Suivi de candidature", "candidature" => $candidature]
            );
        }catch (\Exception $e){$this->erreur->notFound($e->getMessage());}
    }
}