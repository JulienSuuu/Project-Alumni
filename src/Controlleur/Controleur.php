<?php
namespace WebApp\Controlleur;

abstract class Controleur {
    abstract protected function getLayout(): string;

    protected function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres);
        $cheminCorpsVue = $cheminVue;

        require __DIR__ . '/../vue/' . static::getLayout();
    }
}