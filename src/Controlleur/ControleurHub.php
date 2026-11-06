<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\extension\DroitsRGPDRepository;
use WebApp\Services\ConnexionService;
use WebApp\Services\UrlService;
use WebApp\Services\UtilisateurRepositoryService;

class ControleurHub extends Controleur
{

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }


    #[GetMapping("/hub/index")]
    #[Is_Granted([Role::Alumni, Role::AdminSystem, Role::PREA, Role::Departement])]
    #[RequireStates([EtatUtilisateur::ACTIF, EtatUtilisateur::INVITE])]
    public function afficherIndex()
    {
        $utilisateur = Session::getInstance()->getUserData();
        $idUtilisateur = $utilisateur['id'] ?? null;

        $estInvite = ($utilisateur['etat'] ?? null) === EtatUtilisateur::INVITE;
        $motDePasseChange = $utilisateur["mot_de_passe_change"] ?? !$estInvite;
        $aRempliRgpd = false;
        if ($idUtilisateur) {
            $aRempliRgpd = DroitsRGPDRepository::aSesDroits($idUtilisateur);
        }

        $afficherModal = !$motDePasseChange || !$aRempliRgpd;

        if (!$afficherModal && $utilisateur['etat'] === EtatUtilisateur::INVITE && $idUtilisateur !== null ) {
            ConnexionService::updateUserState($idUtilisateur, EtatUtilisateur::ACTIF);
            ConnexionService::updateDateConnexion($idUtilisateur);
        }

        $this->afficherVue("hub.php", [
            'titre' => 'Hub Alumni',
            'afficherModalPremiereConnexion' => $afficherModal,
            'motDePasseChange' => $motDePasseChange,
            'aRempliRgpd' => $aRempliRgpd
        ]);
    }

    #[GetMapping("/hub/me")]
    #[Is_Granted([Role::Alumni, Role::AdminSystem, Role::PREA, Role::Departement])]
    #[RequireStates([EtatUtilisateur::ACTIF])]
    function me(){
        try {
            $session = Session::getInstance()->getUserData();
            $role = $session['role'] ?? null;
            $id = $session['id'] ?? null;
            $profil = UtilisateurRepositoryService::getRepositoryByRole($role)->findByPrimaryKey($id);
            $this->afficherVue("profils/me.php", ['profil' => $profil, 'titre' => "Mon profil"]);
        }catch (\Exception $e){
            Session::getInstance()->flash_error("une erreur est survenue lors de la recherhce de votre profil");
            $this->redirect("hub", "index");
        };
    }
}