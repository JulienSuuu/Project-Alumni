<?php
namespace WebApp\Controlleur;

use JetBrains\PhpStorm\NoReturn;
use WebApp\Services\UrlService;
use WebApp\Services\View;

abstract class Controleur {
    abstract protected function getLayout(): string;

    protected function afficherVue(string $cheminVue, array $parametres = []): void
    {
        $dossierVues = __DIR__ . '/../vue';
        $view = new View($dossierVues);

        $parametres['view'] ??= $view;

        $contenuCorps = $view->render($cheminVue, $parametres);

        $parametres['contenuCorps'] = $contenuCorps;
        $parametres['cheminCorpsVue'] = $cheminVue;

        extract($parametres, EXTR_SKIP);

        require $dossierVues . '/' . static::getLayout();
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