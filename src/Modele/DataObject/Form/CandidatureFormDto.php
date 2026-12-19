<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form;

use DateTime;
use WebApp\HTML\Form\Constraints\DateRange;
use WebApp\HTML\Form\Constraints\Email;
use WebApp\HTML\Form\Constraints\Length;
use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\Constraints\OnlyNumber;
use WebApp\HTML\Form\Constraints\YearRange;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\PersonForm;
use WebApp\Modele\DataObject\Form\base\FormInterface;

final class CandidatureFormDto extends PersonForm implements FormInterface
{
    public ?string $email = null;
    public ?string $dateNaissance = null;
    public ?string $departement = null;
    public ?string $numEtudiant = null;
    public ?string $diplome = null;
    public ?string $parcours = null;
    public ?string $anneeObtention = null;

    /**
     * @throws \DateMalformedStringException
     */
    protected function configureFields(): void
    {
        parent::configureFields();

        $this->addField(new FormField(
            name: 'email',
            label: 'Adresse email',
            type: InputType::Email,
            constraints: [
                new NotBlank("L'adresse email est obligatoire."),
                new Length(254, "L'adresse email est trop longue."),
                new Email("Le format de l'adresse email est invalide."),
            ],
        ));

        $min = new DateTime()->modify('-100 years');
        $max = new DateTime();

        $this->addField(new FormField(
            name: 'dateNaissance',
            label: 'Date de naissance',
            type: InputType::Date,
            constraints: [
                new NotBlank("La date de naissance est obligatoire."),
                new DateRange(
                    min: $min,
                    max: $max,
                    message: "La date de naissance doit être comprise entre le {$min->format('d/m/Y')} au {$max->format('d/m/Y')}.",
                ),
            ],
        ));

        $this->addField(new FormField(
            name: 'departement',
            label: 'Département',
            type: InputType::Select,
            constraints: [
                new NotBlank('Veuillez sélectionner un département.'),
            ],
        ));

        $this->addField(new FormField(
            name: 'numEtudiant',
            label: 'Numéro étudiant',
            type: InputType::Text,
            constraints: [
                new OnlyNumber(
                    exactLength: 8,
                    message: 'Le numéro étudiant doit contenir exactement 8 chiffres.',
                ),
            ],
        ));

        $this->addField(new FormField(
            name: 'diplome',
            label: 'Diplôme',
            type: InputType::Select,
            constraints: [
                new NotBlank('Veuillez sélectionner un diplôme.'),
            ],
        ));

        $this->addField(new FormField(
            name: 'parcours',
            label: 'Parcours',
            type: InputType::Select,
            constraints: [
                new NotBlank('Veuillez sélectionner un parcours.'),
            ],
        ));

        $this->addField(new FormField(
            name: 'anneeObtention',
            label: "Année d'obtention",
            type: InputType::Number,
            constraints: [
                new NotBlank("L'année d'obtention est obligatoire."),
                new OnlyNumber(message: "L'année d'obtention doit être un nombre valide."),
                new YearRange(
                    min: 1968,
                    max: 'current',
                    message: "L'année d'obtention doit être comprise entre 1968 et l'année actuelle.",
                ),
            ],
        ));
    }
}