<?php namespace WebApp\Lib;

class MotDePasse
{
    private static ?MotDePasse $instance = null;
    private string $poivre;
    public function __construct()
    {
        $this->poivre = ConfigParser::getInstance()->getPoivre();
    }

    public static function getInstance(): MotDePasse
    {
        if (is_null(self::$instance)) {
            self::$instance = new MotDePasse();
        }
        return self::$instance;
    }

    public static function genereMDP(string $motDePasseClair): string
    {
        $mdpPoivree = hash_hmac('sha256', $motDePasseClair, self::getInstance()->poivre);
        return password_hash($mdpPoivree, PASSWORD_DEFAULT);
    }

    public static function verifier(string $motDePasseClair, string $hash): bool
    {
        $mdpPoivree = hash_hmac('sha256', $motDePasseClair, self::getInstance()->poivre);
        return password_verify($mdpPoivree, $hash);
    }

    public static function genererMDPaleatoire(int $longueur = 20): string {
        $caracteres = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+-=[]{}|;:,.<>?';
        $max = strlen($caracteres) - 1;
        $password = '';

        for ($i = 0; $i < $longueur; $i++) {
            $password .= $caracteres[random_int(0, $max)];
        }

        return $password;
    }
}