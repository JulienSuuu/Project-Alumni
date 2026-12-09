<?php

namespace WebApp\Modele\DataObject\entity\utilisateur;

use WebApp\HTML\Form\Constraints\PersonName;
use WebApp\Lib\Session;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\base\SessionUser;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;

abstract class Utilisateur implements Entity, SessionUser, UserInterface
{
    readonly public string $id;

	private string $nom;
	private string $prenom;

    private string $motDePasse;

    private string $email;

    private EtatUtilisateur $etat;

    private Role $role;

    private ?string $numeroTelephone;

    private ?string $photoprofil;

    private ?string $nonce;

    private bool $est_verifie;

    private ?bool $toArchive = null;

    private AArchiverInjectorInterface $toArchiveInjector;


    function hasRole(Role $role): bool
    {return $this->role === $role;}

    function hasEtat(EtatUtilisateur $etatUtilisateur): bool
    {return $this->etat === $etatUtilisateur;}

    function getId(): string
    {
        return $this->id;
    }

    public function hasId(string $id): bool
    {
        return $this->id === $id;
    }


    /**
     * @param BuilderUtilisateur $builder
     */
	public function __construct(
        BuilderUtilisateur $builder
    )
	{
		$this->id = $builder->getId();
		$this->nom = $builder->getNom();
		$this->prenom = $builder->getPrenom();
		$this->email = $builder->getEmail();
        $this->role = $builder->getRole();
        $this->etat = $builder->getEtatUtilisateur();
		$this->motDePasse = $builder->getMotDePasse();

        $this->numeroTelephone = $builder->getTelephone();
        $this->photoprofil = $builder->getPhotoprofil();
        $this->nonce= $builder->getNonce();
        $this->est_verifie = $builder->isEstVerifie();
        $this->toArchiveInjector=$builder->getToArchiveInjector();
	}

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): void
    {
        $this->motDePasse = $motDePasse;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
        $this->updateSession();
    }

    public function getEtat(): EtatUtilisateur
    {
        return $this->etat;
    }

    public function setEtat(EtatUtilisateur $etat): void
    {
        $this->etat = $etat;
        $this->updateSession();
    }

    public function getRole(): Role
    {
        return $this->role;
    }

    public function setRole(Role $role): void
    {
        $this->role = $role;
        $this->updateSession();
    }


    public function getNumeroTelephone(): ?string
    {
        return $this->numeroTelephone;
    }

    public function setNumeroTelephone(?string $numeroTelephone): void
    {
        $this->numeroTelephone = $numeroTelephone;
    }

    public function getPhotoprofil(): ?string
    {
        return $this->photoprofil;
    }

    public function setPhotoprofil(?string $photoprofil): void
    {
        $this->photoprofil = $photoprofil;
    }

    public function getNonce(): ?string
    {
        return $this->nonce;
    }

    public function setNonce(?string $nonce): void
    {
        $this->nonce = $nonce;
    }

    public function isEstVerifie(): bool
    {
        return $this->est_verifie;
    }

    public function setEstVerifie(bool $est_verifie): void
    {
        $this->est_verifie = $est_verifie;
    }

    public function getToArchive(): bool{
        if(is_null($this->toArchive)) $this->toArchive = $this->toArchiveInjector->hasBeenAskedToArchive($this->id);
        return $this->toArchive;
    }



    public function getInitiales(): string
    {
        $nom = $this->getNom();
        $prenom = $this->getPrenom();

        return strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1));
    }

    public function updateSession(): void
    {
        if(Session::getInstance()->getOrNullFromUser('id') !== $this->id) return;
        Session::getInstance()->updateUserData(
            [
                "id" => $this->id,
                "mail" => $this->email,
                "role" => $this->role,
                "etat" => $this->etat,
            ]
        );
    }

    function getData(): array
    {
        return array_merge(
            [
                "id" => $this->id,
                "nom" => $this->nom,
                "prenom" => $this->prenom,
                "email" => $this->email,
                "etat" => $this->etat,
                "role" => $this->role,
                "numTel" => $this->numeroTelephone,
                "photoProfil" => $this->photoprofil,
            ],
            $this->getDetails()
        );
    }

    public function updateDetails(PersonForm $form) : self{
        $this->setNom(trim($form->nom ?? $this->nom));
        $this->setPrenom(trim($form->prenom ?? $this->prenom));
        $this->setNumeroTelephone(trim($form->numTel) ?? $this->numeroTelephone);

        return $this;
    }

    abstract function getDetails() : array;
}