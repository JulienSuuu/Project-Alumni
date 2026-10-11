<?php
namespace WebApp\Controlleur;

abstract class ControleurGenerique {
    abstract protected static function getLayout(): string;

    protected static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres);
        $cheminCorpsVue = $cheminVue;

        require __DIR__ . '/../vue/' . static::getLayout();
    }
}