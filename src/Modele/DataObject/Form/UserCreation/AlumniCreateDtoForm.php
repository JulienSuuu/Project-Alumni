<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form\UserCreation;

use WebApp\HTML\Form\Constraints\DateRange;
use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\Constraints\OnlyNumber;
use WebApp\HTML\Form\Constraints\YearRange;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;

final class AlumniCreateDtoForm extends UserCreateDtoForm
{
    public ?string $numEtudiant = null;
    public ?string $dateNaissance = null;
    public ?string $parcours = null;
    public ?string $anneeObtention = null;

    protected function configureFields(): void
    {
        parent::configureFields();

        $this->addField(new FormField(
            name: 'numEtudiant',
            label: 'Numéro étudiant',
            type: InputType::Text,
            constraints: [
                new OnlyNumber(
                    exactLength: 8,
                    message: 'Le numéro étudiant doit contenir exactement 8 chiffres',
                ),
            ],
        ));

        $this->addField(new FormField(
            name: 'dateNaissance',
            label: 'Date de naissance',
            type: InputType::Date,
            constraints: [
                new NotBlank(),
                new DateRange(
                    min: '-100 years',
                    max: 'today',
                    message: "La date de naissance doit être comprise entre il y a 100 ans et aujourd'hui.",
                ),
            ],
        ));

        $this->addField(new FormField(
            name: 'parcours',
            label: 'Parcours',
            type: InputType::Select,
            constraints: [
                new NotBlank(),
            ],
        ));

        $this->addField(new FormField(
            name: 'anneeObtention',
            label: "Année d'obtention",
            type: InputType::Number,
            constraints: [
                new NotBlank(),
                new YearRange(
                    min: 1968,
                    max: 'current',
                    message: "L'année d'obtention doit être comprise entre 1968 et l'année actuelle.",
                ),
            ],
        ));
    }
}