<?php

namespace WebApp\Services;

use Exception;
use WebApp\Attributes\component\Service;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Exceptions\InactiviteException;
use WebApp\Exceptions\InputException;
use WebApp\Exceptions\ValidationException;
use WebApp\Lib\MotDePasse;
use WebApp\Modele\DataObject\entity\utilisateur\extension\AuthDto;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\Form\AuthentificationDtoForm;
use WebApp\Modele\DataObject\Form\PasswordUpdateDtoForm;
use WebApp\Modele\Repository\utilisateur\extension\AuthRepository;
use WebApp\Validator\FormValidator;

#[Service]
class AuthService
{

    private AuthRepository $repository;

    public function __construct(AuthRepository $repository, private FormValidator $validator){
        $this->repository = $repository;
    }

    /**
     * @throws Exception|ValidationException
     */
    public function verifier(AuthentificationDtoForm $form): AuthDto
    {
        $this->verifierBlocage();
        $this->validator->validateWithException($form);

        $auth = $this->recupererAuth($form->login);

        if (!$this->verifierMotDePasse($auth, $form->password)) {
            $this->enregistrerEchecConnexion();
            throw new Exception("Identifiants incorrects.");
        }

        $this->reinitialiserTentatives();

        return $auth;
    }


    /**
     * @throws Exception
     */
    private function recupererAuth(string $login) : AuthDto{
        try {
            $auth = $this->repository->findAuthByEmail($login);
        } catch (Exception $e) {
            $this->enregistrerEchecConnexion();
            throw new Exception("Identifiants incorrects.");
        }

        return $auth;
    }

    /**
     * @throws InactiviteException
     */
    public function verifierDerniereConnexion(AuthDto $auth) {

        if ($auth->etat === EtatUtilisateur::ACTIF) {
            $tempsEcoule = time() - strtotime($auth->derniereConnexion->format('Y-m-d H:i:s'));
            $an = 31536000;

            if ($tempsEcoule > $an) {
                $this->repository->updateState($auth->id, EtatUtilisateur::INACTIF);

                $auth->etat = EtatUtilisateur::INACTIF;

                throw new InactiviteException("Votre compte a été désactivé pour inactivité.");
            }
        }
    }



    /**
     * @throws Exception
     */
    private function verifierBlocage(): void
    {
        $tempsRestant = $this->getTempsAttenteRestant();
        if ($tempsRestant > 0) {
            $minutes = ceil($tempsRestant / 60);
            throw new Exception("Trop de tentatives échouées. Veuillez patienter encore {$minutes} minute(s).");
        }
    }

    private function verifierMotDePasse(AuthDto $utilisateur, string $motDePasse): bool
    {
        if (MotDePasse::verifier($motDePasse, $utilisateur->password)) {
            return true;
        }
        return password_verify($motDePasse, $utilisateur->password);
    }

    private function getDelaiBlocage(int $tentatives) : int
    {
        return match (true) {
            $tentatives < 3 => 0,
            $tentatives === 3 => 300,
            $tentatives === 4 => 900,
            $tentatives === 5 => 3600,
            default => 86400
        };
    }

    private function getTempsAttenteRestant(): int
    {
        $tentatives = $_SESSION['auth_tentatives'] ?? 0;
        $dernierEchec = $_SESSION['auth_dernier_echec'] ?? 0;

        $delaiRequis = $this->getDelaiBlocage($tentatives);
        if ($delaiRequis === 0) {
            return 0;
        }

        $tempsEcoule = time() - $dernierEchec;
        if ($tempsEcoule < $delaiRequis) {
            return $delaiRequis - $tempsEcoule;
        }

        return 0;
    }


    private function enregistrerEchecConnexion(): void
    {
        $_SESSION['auth_tentatives'] = ($_SESSION['auth_tentatives'] ?? 0) + 1;
        $_SESSION['auth_dernier_echec'] = time();
    }

    private function reinitialiserTentatives(): void
    {
        unset($_SESSION['auth_tentatives'], $_SESSION['auth_dernier_echec']);
    }

    /**
     * @throws InputException
     * @throws ValidationException
     * @throws CodeInvalideException
     */
    public function validerChangementMdp(PasswordUpdateDtoForm $form): void{
        if(is_null($form->confirmation)){
            throw new InputException("Renseignez le nouveau mot de passe.");
        }

        if($form->confirmation !== $form->nouveauMotDePasse){
            throw new CodeInvalideException("Les deux mot de passe de corresponde pas");
        }

        $this->validator->validateWithException($form);
    }

    public function genererEtStockerNouveauMotDePasse(PasswordUpdateDtoForm $form): void {
        $utilisateur = $_SESSION['utilisateur']['id'] ?? $_SESSION['utilisateur_en_attente'] ?? null;
        $nouveauMPD = MotDePasse::genereMDP($form->confirmation);
        $this->repository->mettreAJourMDP($utilisateur, $nouveauMPD);
    }

}