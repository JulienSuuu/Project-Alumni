<?php
namespace WebApp\Controlleur;

use JetBrains\PhpStorm\NoReturn;
use WebApp\HTML\View;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Services\UrlService;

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

    protected function redirectToProfile(string $id, ?ReturnTarget $returnTarget = null): never
    {
        if ($returnTarget !== null) {
            $this->redirect($returnTarget->controller, $returnTarget->action, $returnTarget->params);
        }

        $this->redirect('hub', 'utilisateurs/profil', ['id' => $id]);
    }

    protected function fallBack(?ReturnTarget $returnTarget = null): never {
        if ($returnTarget !== null) {
            $this->redirect($returnTarget->controller, $returnTarget->action, $returnTarget->params);
        }

        $this->redirectToHomePage();
    }

}