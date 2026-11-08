<?php
namespace WebApp\Controlleur;

use JetBrains\PhpStorm\NoReturn;
use WebApp\Services\UrlService;

abstract class Controleur {
    abstract protected function getLayout(): string;

    protected function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres);
        $cheminCorpsVue = $cheminVue;

        require __DIR__ . '/../vue/' . static::getLayout();
    }

    #[NoReturn]
    protected function redirect(string $controleur, string $action, array $params = []): void
    {
        header("Location: ".UrlService::generateUrl($controleur, $action, $params));
        exit();
    }

    #[NoReturn]
    protected function redirectToHomePage(): void {
        $this->redirect("hub", "index");
    }

    #[NoReturn]
    protected function redirectToConnexionPage(): void {
        $this->redirect("authentification", "connexion");
    }

}