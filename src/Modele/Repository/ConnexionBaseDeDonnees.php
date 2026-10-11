<?php

namespace WebApp\Modele\Repository;

use \PDO as PDO;

class ConnexionBaseDeDonnees
{
	private static ?ConnexionBaseDeDonnees $instance = null;
	private PDO $pdo;

	public function __construct()
	{
		$configurationBaseDeDonnees = parse_ini_file(
			__DIR__ . '/../../Configuration/ConfigurationBaseDeDonnees.ini',
			false,
			INI_SCANNER_RAW
		);
		$nomHote = $configurationBaseDeDonnees['nomHote'];
		$nomBaseDeDonnee = $configurationBaseDeDonnees['nomBaseDeDonnees'];
		$port = $configurationBaseDeDonnees['port'];
		$schema = $configurationBaseDeDonnees['schema'];
		$login = $configurationBaseDeDonnees['login'];
		$motDePasse = $configurationBaseDeDonnees['motDePasse'];
		$this->pdo = new PDO("pgsql:host=$nomHote;port=$port;dbname=$nomBaseDeDonnee;options='--search_path=$schema'", $login, $motDePasse);
		$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	}

	public static function getPdo(): PDO
	{
		return ConnexionBaseDeDonnees::getInstance()->pdo;
	}

	public static function getInstance(): ConnexionBaseDeDonnees
	{
		if (is_null(ConnexionBaseDeDonnees::$instance))
			ConnexionBaseDeDonnees::$instance = new ConnexionBaseDeDonnees();
		return ConnexionBaseDeDonnees::$instance;
	}

    public static function getPdo(): PDO
    {
        return ConnexionBaseDeDonnees::getInstance()->pdo;
    }
    public static function getInstance(): ConnexionBaseDeDonnees
    {
        if (is_null(ConnexionBaseDeDonnees::$instance))
            ConnexionBaseDeDonnees::$instance = new ConnexionBaseDeDonnees();
        return ConnexionBaseDeDonnees::$instance;
    }


}