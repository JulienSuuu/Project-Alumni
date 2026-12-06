<?php

namespace WebApp\Modele\DataObject\Form\UserCreation;

use WebApp\Attributes\form\Email;
use WebApp\Attributes\form\Length;
use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\PersonName;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\base\FormInterface;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

class UserCreateDtoForm implements UserFormInterface
{
    #[NotBlank]
    #[Length(max: 254, message: "Le nom doit faire au maximum 255 caractères")]
    #[PersonName]
    public ?string $nom = null;

    #[NotBlank]
    #[Length(max: 254, message: "Le prénom doit faire au maximum 255 caractères")]
    #[PersonName]
    public ?string $prenom = null;

    #[NotBlank]
    #[Length(max : 254, message: "Le prénom doit faire au maximum 255 caractères")]
    #[Email]
    public ?string $email=null;

    #[NotBlank]
    public ?string $role = null;

    public function getRole() : ?Role
    {
        return is_null($this->role) ? null : Role::tryFrom($this->role);
    }

    function getEmail(): ?string
    {
        return $this->email;
    }

    function getNom(): ?string
    {
        return $this->nom;
    }

    function getPrenom(): ?string
    {
        return $this->prenom;
    }
}