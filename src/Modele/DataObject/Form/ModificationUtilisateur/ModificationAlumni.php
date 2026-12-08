<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;

use WebApp\HTML\Form\Constraints\Email;
use WebApp\HTML\Form\Constraints\Length;
use WebApp\HTML\Form\Constraints\OnlyNumber;
use WebApp\HTML\Form\Constraints\PersonName;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;

final class ModificationAlumni extends PersonForm
{
    public ?string $statutPro = null;
    public ?string $lienLinkedin = null;
    public ?string $emailSecondaire = null;
    public ?string $nomUsage = null;
    public ?string $numEtudiant = null;

    /** @var list<string>|null */
    public ?array $disponibilites = null;

    protected function configureFields(): void
    {
        parent::configureFields();

        $this->addField(new FormField(
            name: 'statutPro',
            label: 'Statut professionnel',
            type: InputType::Text,
            constraints: [
                new Length(120),
            ],
        ));

        $this->addField(new FormField(
            name: 'lienLinkedin',
            label: 'Lien LinkedIn',
            type: InputType::Url,
            constraints: [
                new Length(100),
            ],
        ));

        $this->addField(new FormField(
            name: 'emailSecondaire',
            label: 'Email secondaire',
            type: InputType::Email,
            constraints: [
                new Email(),
            ],
        ));

        $this->addField(new FormField(
            name: 'nomUsage',
            label: "Nom d'usage",
            type: InputType::Text,
            constraints: [
                new PersonName(),
                new Length(50, 'Le nom dépasse la limite autorisé de 50 caractères'),
            ],
        ));

        $this->addField(new FormField(
            name: 'disponibilites',
            label: 'Disponibilités',
            type: InputType::CheckboxGroup,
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
    }

    /**
     * Retourne la liste des clés de disponibilités actives (valeur booléenne true).
     *
     * @return list<string>
     */
    public function getPositiveDisponibilites(): array
    {
        if ($this->disponibilites === null) {
            return [];
        }

        $activeKeys = [];

        foreach ($this->disponibilites as $key => $value) {
            if (is_string($key) && $value === true) {
                $activeKeys[] = $key;
            }
            elseif (is_string($value) && $value !== '') {
                $activeKeys[] = $value;
            }
        }

        return $activeKeys;
    }

}