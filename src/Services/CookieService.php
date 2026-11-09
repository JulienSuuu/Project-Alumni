<?php

namespace WebApp\Services;
use WebApp\Attributes\component\Service;

#[Service]
class CookieService
{
	public static function enregistrer(string $cle, mixed $valeur, ?int $dureeExpiration = null): void
	{
		$expiration = null ? 0 : $dureeExpiration;
		setcookie(serialize($valeur), serialize($valeur), serialize($expiration));
	}

	public static function lire(string $cle): mixed
	{
		return unserialize($_COOKIE[$cle]);
	}

	public static function contient(string $cle): bool
	{
		return isset($_COOKIE[$cle]);
	}

	public static function supprimer(string $cle, string $path = ""): void
	{
		unset($_COOKIE[$cle]);
		setcookie($cle, "", ["expires" => 1, "path" => $path]);
	}
}