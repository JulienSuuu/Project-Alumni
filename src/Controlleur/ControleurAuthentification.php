<?php

namespace WebApp\Controlleur;

use mysql_xdevapi\Exception;
use WebApp\Modele\DataObject\AuthDto;
use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\DataObject\Utilisateur;
use WebApp\Modele\Repository\AlumniRepository;
use WebApp\Modele\Repository\AuthRepository;
use WebApp\Modele\Repository\UtilisateurRepository;
use WebApp\Services\CookieService;
use WebApp\Services\UrlService;
use WebApp\Services\UtilisateurRepositoryService;

class ControleurAuthentification extends ControleurGenerique
{
    public static function authentifier(): void
    {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        try {
            $tempsRestant = self::getTempsAttenteRestant();
            if ($tempsRestant > 0) {
                $minutes = ceil($tempsRestant / 60);
                throw new Exception("Trop de tentatives échouées. Veuillez patienter encore {$minutes} minute(s).");
            }

            if (empty($login) || empty($password)) {
                throw new Exception("Veuillez renseigner votre adresse email et votre mot de passe.");
            }

            if (!filter_var($login, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Le format de l'adresse email est invalide.");
            }

            if (!self::estFormatMotDePasseValide($password)) {
                self::enregistrerEchecConnexion();
                throw new Exception("Le mot de passe ne respecte pas les critères de sécurité (12 caractères minimum, majuscule, minuscule, chiffre et caractère spécial).");
            }

            try {
                $auth = (new AuthRepository())->findAuthByEmail($login);
            } catch (Exception $e) {
                self::enregistrerEchecConnexion();
                throw new Exception("Identifiants incorrects.");
            }

            if (!self::verifierMotDePasse($auth, $password)) {
                self::enregistrerEchecConnexion();
                throw new Exception("Identifiants incorrects.");
            }

            self::reinitialiserTentatives();

            if(!self::verifierMotDePasse($auth, $password)){return;}


            $canAccess = null;

            $canAccess = match ($auth->etat) {
                EtatUtilisateur::ARCHIVE => self::gererArchivage($auth),
                EtatUtilisateur::SUSPENDU => self::gererSuspension($auth),
                default => null
            };

            if($canAccess !== null){exit();}

            if ($auth->etat === EtatUtilisateur::INVITE) {
                $_SESSION['utilisateur_en_attente'] = $auth->id;
                header("Location: " . UrlService::generateUrl("connexion", "securite"));
                exit();
            }

            $auth->updateSession();
            self::creerCookieRGPD($auth);

            if (!isset($_COOKIE["a2f_valide"])) {
                header("Location: " . UrlService::generateUrl("connexion", "a2f"));
                exit();
            }

            header("Location: " . UrlService::generateUrl("hub", "index"));
            exit();

        } catch (Exception $e) {
            static::afficherVue('connexion/connexion.php', [
                'titre' => 'Connexion - Alumni IUT',
                'erreur' => $e->getMessage(),
                'loginSaisi' => $login
            ]);
        }
    }

    private static function estFormatMotDePasseValide(string $password): bool
    {
        if (mb_strlen($password) < 12) {
            return false;
        }
        $aMajuscule = preg_match('/[A-Z]/', $password);
        $aMinuscule = preg_match('/[a-z]/', $password);
        $aChiffre = preg_match('/[0-9]/', $password);
        $aSpecial = preg_match('/[^a-zA-Z0-9]/', $password);

        return $aMajuscule && $aMinuscule && $aChiffre && $aSpecial;
    }

    private static function verifierMotDePasse(AuthDto $utilisateur, string $password): bool
    {
        return password_verify($password, $utilisateur->password);
    }

    private static function getDelaiBlocage(int $tentatives): int
    {
        return match (true) {
            $tentatives < 3 => 0,
            $tentatives === 3 => 300,
            $tentatives === 4 => 900,
            $tentatives === 5 => 3600,
            default => 86400
        };
    }

    private static function getTempsAttenteRestant(): int
    {
        $tentatives = $_SESSION['auth_tentatives'] ?? 0;
        $dernierEchec = $_SESSION['auth_dernier_echec'] ?? 0;

        $delaiRequis = self::getDelaiBlocage($tentatives);
        if ($delaiRequis === 0) {
            return 0;
        }

        $tempsEcoule = time() - $dernierEchec;
        if ($tempsEcoule < $delaiRequis) {
            return $delaiRequis - $tempsEcoule;
        }

        return 0;
    }

    private static function enregistrerEchecConnexion(): void
    {
        $_SESSION['auth_tentatives'] = ($_SESSION['auth_tentatives'] ?? 0) + 1;
        $_SESSION['auth_dernier_echec'] = time();
    }

    private static function reinitialiserTentatives(): void
    {
        unset($_SESSION['auth_tentatives'], $_SESSION['auth_dernier_echec']);
    }

    protected static function getLayout(): string
    {
        return 'layout.php';
    }

    private static function gererRevision(AuthDto $utilisateur)
    {
    }

    private static function gererArchivage(AuthDto $utilisateur) : bool
    {
        throw new Exception("Ce compte est archivé et ne peut plus être utilisé.");
    }

    private static function gererSuspension(AuthDto $utilisateur): bool
    {
        throw new Exception("Ce compte a été suspendu ou désactivé.");
    }

    private static function creerCookieRGPD(AuthDto $utilisateur): void
    {
        if (method_exists($utilisateur, 'getRGPD')) {
            CookieService::enregistrer("token_RGPD", $utilisateur->getRGPD());
        }
    }

    public static function afficherFormulaire(): void
    {
        static::afficherVue('connexion/connexion.php', [
            'titre' => 'Connexion - Alumni IUT'
        ]);
    }
}
