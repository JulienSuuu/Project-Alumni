<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form;

use WebApp\HTML\Form\Constraints\FormConstraint;
use WebApp\HTML\Form\Constraints\LengthMin;
use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\Constraints\Regex;

use WebApp\HTML\Form\PasswordField;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;
use WebApp\Modele\DataObject\Form\base\FormInterface;

final class PasswordUpdateDtoForm extends AbstractFormDto implements FormInterface
{
    public ?string $nouveauMotDePasse = null;
    public ?string $confirmation = null;

    protected function configureFields(): void
    {
        $passwordConstraints = $this->createPasswordConstraints();

        $this->addField(new PasswordField(
            name: 'nouveauMotDePasse',
            label: 'Nouveau mot de passe',
            constraints: $passwordConstraints,
        ));

        $this->addField(new PasswordField(
            name: 'confirmation',
            label: 'Confirmation du mot de passe',
            constraints: $passwordConstraints,
        ));
    }

    /**
     * @return list<FormConstraint>
     */
    private function createPasswordConstraints(): array
    {
        return [
            new NotBlank(),
            new LengthMin(12, 'Votre mot de passe doit contenir au minimum 12 caractères'),
            new Regex('/[A-Z]/', 'Votre mot de passe doit contenir au minimum une majuscule'),
            new Regex('/[a-z]/', 'Le mot de passe doit contenir au moins une minuscule.'),
            new Regex('/[0-9]/', 'Le mot de passe doit contenir au moins un chiffre.'),
            new Regex('/[^a-zA-Z0-9]/', 'Le mot de passe doit contenir au moins un caractère spécial.'),
        ];
    }
}