<?php
namespace WebApp\Controlleur;

abstract class ControleurGenerique {
    protected static function afficherVue(string $cheminVue, array $parametres = []) {
        extract($parametres);
        $cheminCorpsVue = $cheminVue;
        require __DIR__ . '/../vue/layout.php';
    }
}