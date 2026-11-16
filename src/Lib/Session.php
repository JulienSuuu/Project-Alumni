<?php

namespace WebApp\Lib;

use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\SessionExpireeException;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;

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


    public function updateUserData(array $data): void
    {
        try {
            $user = $this->get("utilisateur");
            $this->set("utilisateur", [...$user, ...$data]);

        }catch (DataNotFoundException $e){
            $this->set("utilisateur", $data);
        }
    }

    public function getUserData(): ?array {
        return $this->getOrNull("utilisateur");
    }

    /**
     * @throws DataNotFoundException
     */
    public function getFromUser(string $key) : mixed{
        return $this->get("utilisateur")[$key] ?? null;
    }

    public function getOrNullFromUser(string $key) : mixed{
        return $this->getOrNull("utilisateur")[$key] ?? null;

    }

    public function existFromUser(string $key) : bool{
        return $this->getOrNullFromUser($key) !== null;
    }

    public static function getInstance() : Session {
        if(!isset(self::$instance)){
            self::$instance = new self();
        }

        return self::$instance;
    }


    public function popOrNull(string $key): mixed
    {
        $data = $this->getOrNull($key);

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
     */
    public function get(string $key) : mixed {
        if(!isset($_SESSION[$key])) {
            throw new DataNotFoundException("la valeur attribué à votre session n'est pas active, veuillez réessayer");
        }

        return $_SESSION[$key];
    }

    public function getOrNull(string $key)  : mixed{
        try {
            return $this->get($key);
        }catch (DataNotFoundException $e){
            return null;
        }
    }

    public function set(string $key, mixed $value) : void {
        $_SESSION[$key] = $value;
    }

    public function exists(string $key) : bool {
        return isset($_SESSION[$key]);
    }

    public function unset(string $key) : void {
        unset($_SESSION[$key]);
    }

    public function unsetValue(string $key, string $value) : void {
        unset($_SESSION[$key][$value]);
    }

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