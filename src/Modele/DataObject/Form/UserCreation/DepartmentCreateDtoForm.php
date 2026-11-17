<?php

namespace WebApp\Modele\DataObject\Form\UserCreation;

use WebApp\Attributes\form\NotBlank;

class DepartmentCreateDtoForm extends UserCreateDtoForm
{
    #[NotBlank]
    public ?string $departement = null;
}