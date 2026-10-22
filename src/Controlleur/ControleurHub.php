<?php

namespace WebApp\Controlleur;

use WebApp\Modele\DataObject\EtatUtilisateur;
use WebApp\Modele\Repository\DroitsRGPDRepository;
use WebApp\Services\UtilisateurRepositoryService;

class ControleurHub extends Controleur
{

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    public function afficherIndex()
    {
        $utilisateur = $_SESSION['utilisateur'] ?? null;
        $idUtilisateur = $utilisateur['id'] ?? null;

        $estInvite = ($utilisateur['etat'] ?? null) === EtatUtilisateur::INVITE;
        $motDePasseChange = $_SESSION['utilisateur']['mot_de_passe_change'] ?? !$estInvite;
        $aRempliRgpd = false;

        if ($idUtilisateur) {
            $aRempliRgpd = DroitsRGPDRepository::aSesDroits($idUtilisateur);
        }

        $afficherModal = $estInvite || !$aRempliRgpd || !$motDePasseChange;

        $this->afficherVue("hub.php", [
            'titre' => 'Hub Alumni',
            'afficherModalPremiereConnexion' => $afficherModal,
            'motDePasseChange' => $motDePasseChange,
            'aRempliRgpd' => $aRempliRgpd
        ]);
    }


    function me(){
        try {
            $session = $_SESSION['utilisateur'];
            $role = $session['role'];
            $id = $session['id'];
            $profil = UtilisateurRepositoryService::getRepositoryByRole($role)->findByPrimaryKey($id);
            $this->afficherVue("profils/me.php", ['profil' => $profil, 'titre' => "Mon profil"]);
        }catch (\Exception $e){

        };
    }
}