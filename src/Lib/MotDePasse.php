<?php

namespace WebApp\Lib;
class MotDePasse
{
    private static  ?MotDePasse $instance = null;
    private String $poivre="M7UKGv9fkptxwbSmZvlr1U";
    public function __construct()
    {

        $mdp = parse_ini_file(
            __DIR__ . '/../../Configuration/mdp.ini',
            false,
            INI_SCANNER_RAW
        );
        if(isset($mdp['poivre'])){
            $this->poivre = $mdp['poivre'];
        }
    }
    public static function getInstance(): ?MotDePasse
    {
        return self::$instance;
    }
    public static function genereMDP(String $motDePasseClair) : string {

        $mdpPoivree=hash_hmac('sha256', $motDePasseClair, self::getInstance()->poivre);
        $nouveauMDPHache= hash($mdpPoivree, PASSWORD_DEFAULT);

        return $nouveauMDPHache;
    }

}