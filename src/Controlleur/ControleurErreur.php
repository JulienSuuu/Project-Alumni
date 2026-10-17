<?php

namespace WebApp\Controlleur;

use WebApp\Services\UrlService;

class ControleurErreur extends Controleur
{

    function __construct(private readonly string $layout)
    {}


    function notFound(): void
    {
        http_response_code(404);

        $this->afficherVue(
            "erreur/404",
            ["titre" => "Page introuvable"],
        );
    }

    function forbidden(): void
    {
        http_response_code(403);

        $this->afficherVue(
            "erreur/403",
            ["titre" => "Accès refusé"],
        );
    }


    protected function getLayout(): string
    {
        return $this->layout;
    }
}