<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\utilisateur\extension\DroitsRGPDRepository;
use WebApp\Services\ConnexionService;
use WebApp\Services\UrlService;
use WebApp\Services\UtilisateurService;

#[Controler]
class ControleurHub extends Controleur
{

    protected function getLayout(): string
    {
        return 'layoutHub.php';
    }

    public function __construct(
        private DroitsRGPDRepository $droitsRGPDRepository,
        private UtilisateurService $utilisateurService,
        private ConnexionService $connexionService
    )
    {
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
            $aRempliRgpd = $this->droitsRGPDRepository->aSesDroits($idUtilisateur);
        }

        $afficherModal = !$motDePasseChange || !$aRempliRgpd;

        if (!$afficherModal && $utilisateur['etat'] === EtatUtilisateur::INVITE && $idUtilisateur !== null ) {
            $this->connexionService->updateUserState($idUtilisateur, EtatUtilisateur::ACTIF);
            Session::getInstance()->updateUserData(["etat" => EtatUtilisateur::ACTIF]);
            $this->connexionService->updateDateConnexion($idUtilisateur);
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
            $profil = $this->utilisateurService->getRepositoryByRole($role)->findByPrimaryKey($id);
            $this->afficherVue("profils/me.php", ['profil' => $profil, 'titre' => "Mon profil"]);
        }catch (\Exception $e){
            Session::getInstance()->flash_error("une erreur est survenue lors de la recherhce de votre profil");
            $this->redirect("hub", "index");
        };
    }

    #[GetMapping("/hub/candidatures")]
    #[Is_Granted([Role::AdminSystem, Role::Departement, Role::PREA])]
    #[RequireStates([EtatUtilisateur::ACTIF])]
    public function reviserCandidatures(): void
    {
        $this->afficherVue("candidature/reviserDemandes.php", [
            'titre' => 'Révision des candidatures'
        ]);
    }
}