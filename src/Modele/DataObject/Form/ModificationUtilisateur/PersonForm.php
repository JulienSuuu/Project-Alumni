<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;

use WebApp\HTML\Form\Constraints\Length;
use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\Constraints\PersonName;
use WebApp\HTML\Form\Constraints\Regex;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;

class PersonForm extends AbstractFormDto
{
    public ?string $nom = null;
    public ?string $prenom = null;
    public ?string $numTel = null;

    protected function configureFields(): void
    {
        $this->addField(new FormField(
            name: 'nom',
            label: 'Nom',
            type: InputType::Text,
            constraints: [
                new NotBlank('Le nom est obligatoire.'),
                new Length(50, 'Le nom dépasse la limite autorisé de 50 caractères'),
                new PersonName('Le nom ne doit contenir que des lettres et des tirets simples.'),
            ],
        ));

        $this->addField(new FormField(
            name: 'prenom',
            label: 'Prénom',
            type: InputType::Text,
            constraints: [
                new NotBlank('Le prénom est obligatoire.'),
                new Length(50, 'le prénom dépasse la limite autorisé de 50 caractères'),
                new PersonName('Le prénom ne doit contenir que des lettres et des tirets simples.'),
            ],
        ));

        $this->addField(new FormField(
            name: 'numTel',
            label: 'Téléphone',
            type: InputType::Tel,
            constraints: [
                new Regex(
                    '/^(?:(?:\+|00)33|0)\s*[1-9](?:[\s.-]*\d{2}){4}$/',
                    'Le numéro de téléphone est invalide. Veuillez entrer un numéro de téléphone français.',
                ),
            ],
        ));
    }
}