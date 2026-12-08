<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form;

use WebApp\HTML\Form\Constraints\Email;
use WebApp\HTML\Form\Constraints\Length;
use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;
use WebApp\HTML\Form\PasswordField;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;
use WebApp\Modele\DataObject\Form\base\FormInterface;

final class AuthentificationDtoForm extends AbstractFormDto implements FormInterface
{
    public ?string $login = null;
    public ?string $password = null;

    protected function configureFields(): void
    {
        $this->addField(new FormField(
            name: 'login',
            label: 'login',
            type: InputType::Email,
            constraints: [
                new NotBlank(),
                new Length(254, 'Votre login doit contenir au maximum 254 caractères'),
                new Email(),
            ],
        ));

        $this->addField(new PasswordField(
            name: 'password',
            label: 'Mot de passe',
            constraints: [
                new NotBlank(),
            ],
        ));
    }
}