<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\extension;

use WebApp\Attributes\Inject;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\AArchiverRepository;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;

readonly class UtilisateurData
{
    private bool $toArchive;
    public function __construct(private array $data,#[Inject(AArchiverRepository::class)]private AArchiverInjectorInterface $AArchiverInjector)
    {
        $loadedToArchive = $this->AArchiverInjector->hasBeenAskedToArchive($this->getId());
        $this->toArchive = $loadedToArchive;
    }


    public function getData(): array{
        return $this->data;
    }
    public function getFromData(string $key): mixed{
        return $this->data[$key] ?? null;
    }

    public function getRole() : ?Role
    {
        return $this->getFromData("roleutilisateur") !== null ? Role::tryFrom($this->getFromData("roleutilisateur")) : null;
    }

    public function getNom() : string {
        return $this->getFromData("nom") ?? '';
    }

    public function getPrenom() : string {
        return $this->getFromData("prenom") ?? '';
    }

    public function getEmail() : string {
        return $this->getFromData("email") ?? '';
    }

    public function getPhotoProfil() : ?string {
        return $this->getFromData("photoprofil") ?? null;
    }

    public function getInitiales(): string
    {
        $nom = $this->getNom();
        $prenom = $this->getPrenom();

        return strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
    }

    public function getId() : string {
        return $this->getFromData("id") ?? '';
    }

    public function getNumeroTelephone() : ?string {
        return $this->getFromData("numtelephone") ?? null;
    }

    public function isValidated() : bool
    {
        return $this->getFromData("est_verifie") ?? false;
    }

    public function getTempInactivite(): ?string
    {
        $derniereConnexion = $this->getFromData("derniereconnexion");

        if (empty($derniereConnexion)) {
            return "Jamais connecté";
        }

        $dateConnexion = new \DateTime($derniereConnexion);
        $maintenant = new \DateTime();
        $intervalle = $dateConnexion->diff($maintenant);

        if ($intervalle->days > 0) {
            return $intervalle->days . " jour(s)";
        } elseif ($intervalle->h > 0) {
            return $intervalle->h . " heure(s)";
        } elseif ($intervalle->i > 0) {
            return $intervalle->i . " minute(s)";
        }

         return "À l'instant";
    }

    public function getEtat() : ?EtatUtilisateur {
        return $this->getFromData("etatu")  !== null ? EtatUtilisateur::tryFrom($this->getFromData("etatu")) : null;
    }

    public function isSuspendu(): bool
    {
        return $this->getEtat() === EtatUtilisateur::SUSPENDU;
    }

    public function canToggleSuspension(): bool
    {
        return $this->getEtat() !== EtatUtilisateur::ARCHIVE
            && $this->getEtat() !== EtatUtilisateur::INVITE;
    }

    public function canBeArchived(): bool
    {
        return $this->getEtat() !== EtatUtilisateur::ARCHIVE;
    }

    public function askedToBeArchived(): bool
    {
        return $this->toArchive;
    }
}