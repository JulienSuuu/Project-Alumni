<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form\UserCreation;

use WebApp\HTML\Form\Constraints\Email;
use WebApp\HTML\Form\Constraints\Length;
use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\Constraints\PersonName;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

class UserCreateDtoForm extends AbstractFormDto implements UserFormInterface
{
    public ?string $nom = null;
    public ?string $prenom = null;
    public ?string $email = null;
    public ?string $role = null;

    protected function configureFields(): void
    {
        $this->addField(new FormField(
            name: 'nom',
            label: 'Nom',
            type: InputType::Text,
            constraints: [
                new NotBlank(),
                new Length(max: 254, message: 'Le nom doit faire au maximum 255 caractères'),
                new PersonName(),
            ],
        ));

        $this->addField(new FormField(
            name: 'prenom',
            label: 'Prénom',
            type: InputType::Text,
            constraints: [
                new NotBlank(),
                new Length(max: 254, message: 'Le prénom doit faire au maximum 255 caractères'),
                new PersonName(),
            ],
        ));

        $this->addField(new FormField(
            name: 'email',
            label: 'Adresse email',
            type: InputType::Email,
            constraints: [
                new NotBlank(),
                new Length(max: 254, message: 'Le prénom doit faire au maximum 255 caractères'),
                new Email(),
            ],
        ));

        $this->addField(new FormField(
            name: 'role',
            label: 'Rôle',
            type: InputType::Select,
            constraints: [
                new NotBlank(),
            ],
        ));
    }

    public function getRole(): ?Role
    {
        return is_null($this->role) ? null : Role::tryFrom($this->role);
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }
}