<?php

namespace WebApp\Controlleur;

use DateTime;
use WebApp\Exceptions\ArchiveException;
use WebApp\Exceptions\CandidatureException;
use WebApp\Exceptions\DoubleInscriptionException;
use WebApp\Exceptions\SuspensionException;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\CandidatureDTO;
use WebApp\Modele\Repository\CandidatureRepository;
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

    public function afficherConfirmation(): void
    {
        if (!isset($_SESSION['candidature_soumise']) || $_SESSION['candidature_soumise'] !== true) {
            header('Location: ' . UrlService::generateUrl("authentification", "connexion"));
            exit();
        }

        unset($_SESSION['candidature_soumise']);

        $this->afficherVue('candidature/confirmationCandidature.php', [
            'titre' => 'Candidature en attente'
        ]);
    }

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
            $_SESSION['candidature_soumise'] = true;
            header('Location: '. UrlService::generateUrl("candidature", "confirmation"));
        }
        catch (DoubleInscriptionException|ArchiveException $e) {
            $_SESSION['flash_erreur'] = $e->getMessage();
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
            exit();
        }
        catch (SuspensionException $e) {
            $_SESSION['flash_erreur'] = $e->getMessage();
            header("Location: " . UrlService::generateUrl("authentification", "connexion"));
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

    public static function afficherCompteUtilisateur(): void
    {
        static::afficherVue('Administrateur/affichageCompteUtilisateur.php');
    }

    public static function gestionUtilisateur(): void
    {
        static::afficherVue('Administrateur/gestionUtilisateur.php');
    }

    public static function afficherCompteUtilisateur(): void
    {
        static::afficherVue('Administrateur/affichageCompteUtilisateur.php');
    }
}