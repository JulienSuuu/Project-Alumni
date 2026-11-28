<?php

namespace WebApp\Lib;

use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\SessionExpireeException;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\ValueObject\ButtonReturn;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;

/**
 * Classe utilitaire permettant de lire une session active
 */
class Session
{
    private static Session $instance;

    /**
     * @throws SessionExpireeException
     */
    private function __construct(){
        if(session_status() === PHP_SESSION_NONE){
            throw new SessionExpireeException("La session n'est pas active, veuillez réouvrir le site sur une autre page");
        }
    }

    /**
     * met à jour ou ajoute les nouvelles données au tableau utilisateur
     * @param array $data
     * @return void
     */
    public function updateUserData(array $data): void
    {
        try {
            $user = $this->get("utilisateur");
            $this->set("utilisateur", [...$user, ...$data]);

        }catch (DataNotFoundException $e){
            $this->set("utilisateur", $data);
        }
    }

    /**
     * @return array|null les données du tableau utilisateur ou null
     */
    public function getUserData(): ?array {
        return $this->getOrNull("utilisateur");
    }

    /**
     * @param string $key
     * @return mixed la donnée, attribué à la clé, de l'utilisateur ou une erreur
     *@throws DataNotFoundException
     */
    public function getFromUser(string $key) : mixed{
        return $this->get("utilisateur")[$key] ?? null;
    }

    /**
     * @param string $key
     * @return mixed la donnée, attribué à la clé, de l'utilisateur ou null
     */
    public function getOrNullFromUser(string $key) : mixed{
        return $this->getOrNull("utilisateur")[$key] ?? null;

    }

    /**
     * @param string $key
     * @return bool si la donnée, attribué à la clé, de l'utilisateur existe bien
     */
    public function existFromUser(string $key) : bool{
        return $this->getOrNullFromUser($key) !== null;
    }


    public static function getInstance() : Session {
        if(!isset(self::$instance)){
            self::$instance = new self();
        }

        return self::$instance;
    }

    /**
     * Récupère et retire immédiatement la donnée attribuée à la clé en session (lecture unique).
     * Idéal pour les messages flash, erreurs de formulaire ou données temporaires.
     *
     * ATTENTION : Ne jamais utiliser pour des données persistantes comme l'utilisateur connecté
     * (utiliser {@see Session::getOrNullFromUser()} à la place).
     *
     * @param string $key La clé de la donnée temporaire en session.
     * @return mixed La donnée attribuée, ou null si la clé n'existe pas.
     */
    public function popOrNull(string $key): mixed
    {
        $data = $this->getOrNull($key);

        if ($key === 'utilisateur') {
            throw new \LogicException("Impossible d'utiliser popOrNull() sur la session utilisateur. Utilisez getOrNullFromUser().");
        }

        if ($data !== null) {
            $this->unset($key);
        }

        return $data;
    }

    public function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /**
     * @throws DataNotFoundException
     * @return mixed la donnée attribué à la clé ou une erreur
     */
    public function get(string $key) : mixed {
        if(!isset($_SESSION[$key])) {
            throw new DataNotFoundException("la valeur attribué à votre session n'est pas active, veuillez réessayer");
        }

        return $_SESSION[$key];
    }

    /**
     * @param string $key
     * @return mixed la donnée attribué à la clé ou null
     */
    public function getOrNull(string $key)  : mixed{
        try {
            return $this->get($key);
        }catch (DataNotFoundException $e){
            return null;
        }
    }

    /**
     * Enregistre une donnée dans la session
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function set(string $key, mixed $value) : void {
        $_SESSION[$key] = $value;
    }

    /**
     * @param string $key
     * @return bool si la clé existe
     */
    public function exists(string $key) : bool {
        return isset($_SESSION[$key]);
    }

    public function setFallBack(ReturnTarget $target, string $key = "fallBack") : void{
        $this->set($key, $target);
    }

    public function setReturnButton(ButtonReturn $button, string $key = 'buttonReturn') : void{
        $this->set($key, $button);
    }

    public function popOrNullButtonReturn(string $key = 'buttonReturn') : ?ButtonReturn{
        return $this->getOrNull($key);
    }

    public function getOrNullButtonReturn(string $key = 'buttonReturn') : ?ButtonReturn{
        return $this->getOrNull($key);
    }

    public function popOrNullReturn(string $key = 'returnTarget') : ?ReturnTarget{
        return $this->getOrNull($key);
    }

    public function getOrNullReturn(string $key = 'returnTarget') : ?ReturnTarget{
        return $this->getOrNull($key);
    }


    /**
     * Retire la clé et la/les données associée/s
     * @param string $key
     * @return void
     */
    public function unset(string $key) : void {
        unset($_SESSION[$key]);
    }

    /**
     *  Retire les données d'une clé (un tableau)
     * @param string $key
     * @param string $value
     * @return void
     */
    public function unsetValue(string $key, string $value) : void {
        unset($_SESSION[$key][$value]);
    }

    /**
     * Déconnecte la session
     * @return void
     */
    public  function disconnect() : void {
        $this->unset('utilisateur');
    }


    public function flash_success(string $message) : void {
        $this->set("flash_success", $message);
    }

    public function flash_error(string $message) : void {
        $this->set("flash_erreur", $message);
    }

    public function flash_warning(string $message) : void {
        $this->set("flash_warning", $message);
    }

    public function flash_info(string $message) : void {
        $this->set("flash_info", $message);
    }
}