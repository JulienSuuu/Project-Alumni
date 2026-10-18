<?php

namespace WebApp\Controlleur;

class ControleurHub extends Controleur
{

    protected function getLayout(): string
    {
        return 'layout.php';
    }

    function afficherIndex()
    {
        $this->afficherVue("hub.php");
    }
}