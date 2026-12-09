<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;

use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;

final class ModificationDepartement extends PersonForm
{
    public ?string $departement = null;

    protected function configureFields(): void
    {
        parent::configureFields();

        $this->addField(new FormField(
            name: 'departement',
            label: 'Département',
            type: InputType::Select,
            constraints: [
                new NotBlank('Veuillez sélectionner un département.'),
            ],
        ));
    }
}