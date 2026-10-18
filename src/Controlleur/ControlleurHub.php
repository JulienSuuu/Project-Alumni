<?php

namespace WebApp\Controlleur;

class ControlleurHub extends Controleur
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