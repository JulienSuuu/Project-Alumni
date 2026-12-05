<?php

namespace WebApp\Modele\DataObject\Form\base;

use WebApp\Modele\DataObject\enum\Role;

interface IdentityFormInterface
{
    function getRole() : ?Role;
    function getEmail() : ?string;
    function getNom() : ?string;
    function getPrenom() : ?string;
}