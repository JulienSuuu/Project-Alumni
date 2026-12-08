<?php

declare(strict_types=1);

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;

use WebApp\HTML\Form\Constraints\NotBlank;
use WebApp\HTML\Form\Constraints\ValidProfilPhoto;
use WebApp\HTML\Form\FormField;
use WebApp\HTML\Form\InputType;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;
use WebApp\Modele\DataObject\Form\base\FormInterface;

final class ModificationPhotoForm extends AbstractFormDto implements FormInterface
{
    public string $tmpName = '';
    public int $size = 0;
    public int $error = UPLOAD_ERR_NO_FILE;

    protected function configureFields(): void
    {
        $this->addField(new FormField(
            name: 'tmpName',
            label: 'Photo de profil',
            type: InputType::File,
            constraints: [
                new NotBlank('Aucune photo sélectionnée'),
                new ValidProfilPhoto(),
            ],
        ));
    }
}