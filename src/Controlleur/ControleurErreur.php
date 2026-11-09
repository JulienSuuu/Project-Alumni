<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Services\UrlService;

#[Controler]
class ControleurErreur extends Controleur
{

    function __construct(private readonly string $layout)
    {}


    public function notFound(string $message = "La page que vous recherchez n'existe pas ou a été déplacée.", array $redirection = []): void
    {
        http_response_code(404);

        $this->afficherVue("erreur/404.php", [
            "titre" => "Page introuvable",
            "message" => $message,
            "redirection" => $redirection
        ]);
    }

    public function forbidden(string $message = "Vous n'avez pas les autorisations nécessaires pour accéder à cette ressource.", array $redirection = []): void
    {
        http_response_code(403);

        $this->afficherVue("erreur/403.php", [
            "titre" => "Accès refusé",
            "message" => $message,
            "redirection" => $redirection
        ]);
    }


    protected function getLayout(): string
    {
        return $this->layout;
    }
}