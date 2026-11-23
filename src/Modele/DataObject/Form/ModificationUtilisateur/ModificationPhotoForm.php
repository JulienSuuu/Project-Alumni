<?php

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;


use WebApp\Attributes\form\NotBlank;
use WebApp\Attributes\form\ValidProfilPhoto;

class ModificationPhotoForm
{
    #[NotBlank(message: "Aucune photo sélectionnée")]
    #[ValidProfilPhoto]
    public string $tmpName = '';

    public int $size = 0;

    public int $error = UPLOAD_ERR_NO_FILE;
}