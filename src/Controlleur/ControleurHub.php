<?php

namespace WebApp\Controlleur;

use WebApp\Attributes\component\Controler;
use WebApp\Attributes\routeur\GetMapping;
use WebApp\Attributes\routeur\Is_Granted;
use WebApp\Attributes\routeur\RequireStates;
use WebApp\Factory\ViewFactory;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\ValueObject\ReturnTarget;
use WebApp\Modele\Repository\utilisateur\extension\DroitsRGPDRepository;
use WebApp\Services\ConnexionService;
use WebApp\Services\utilisateur\UtilisateurService;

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
        private ConnexionService $connexionService,
        private ViewFactory $viewFactory,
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
            Session::getInstance()->set('updateReturnTarget', new ReturnTarget("hub", "me"));

            $intermediaire = $this->viewFactory->createViewForTargetProfile($profil->getRole());



            $this->afficherVue("utilisateur/profils/me.php", ['profil' => $profil, 'titre' => "Mon profil", 'intermediaire' => $intermediaire]);
        }catch (\Exception $e){
            Session::getInstance()->flash_error("une erreur est survenue lors de la recherche de votre profil");
            $this->redirect("hub", "index");
        };
    }
}