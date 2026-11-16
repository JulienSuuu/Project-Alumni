<?php

namespace WebApp\Modele\DataObject\Form\ModificationUtilisateur;


use WebApp\Attributes\form\DateRange;
use WebApp\Attributes\form\Email;
use WebApp\Attributes\form\Length;
use WebApp\Attributes\form\PersonName;
use WebApp\Attributes\form\Regex;
use WebApp\Modele\DataObject\Form\CandidatureFormDto;

class ModificationAlumni extends CandidatureFormDto
{
    #[DateRange('-100 years', 'today', "La date de naissance doit être comprise entre il y a 100 ans et aujourd'hui.")]
    public ?string $dateNaissance = null;
    #[Length(120)]
    public ?string $statutPro = null;
    #[Length(100)]
    public ?string $lienLinkedin = null;
    #[Email]
    public ?string $emailSecondaire = null;
    #[PersonName]
    #[Length(50, "Le nom dépasse la limite autorisé de 50 caractères")]
    public ?string $nomUsage = null;
    public ?array $disponibilites = null;
}