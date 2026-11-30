<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Services\utilisateur\UtilisateurService;

#[Controler]
class ControleurMail extends Controleur
{

    public function __construct(
        private UtilisateurService $service,
    ){

    }

    #[GetMapping("/mail/verification")]
    public function verifierMail(): void {
        $nonce = $_GET['nonce'] ?? '';
        try{
            $this->service->verifierMail($nonce);
            $this->afficherVue(
                cheminVue: 'utilisateur/verifierMail.php',
                parametres : ["titre"=> "Verification Mail"]);

        }catch (\Exception $e){
            print_r($e->getMessage());}
    }


    protected function getLayout(): string
    {
        return 'layout.php';
    }
}