<?php

namespace WebApp\Modele\DataObject\Form\base;

use WebApp\Modele\DataObject\enum\Role;

interface UserFormInterface extends FormInterface
{
    function getRole() : ?Role;
}