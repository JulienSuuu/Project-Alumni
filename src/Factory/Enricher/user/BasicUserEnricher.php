<?php

namespace WebApp\Factory\Enricher\user;

use Random\RandomException;
use WebApp\Attributes\component\Enricher;
use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Lib\UuidGenerator;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;

#[Enricher]
class BasicUserEnricher implements UserEnricherInterface
{
    /**
     * @param UserFormInterface $user
     * @param BuilderUtilisateur $builder
     * @return void
     * @throws RandomException
     */
    function enrich(UserFormInterface $user, BuilderInterface $builder): void
    {
            $builder
                ->setId(UuidGenerator::guidv4())
                ->setRole($user->getRole())
                ->setEmail($user->getEmail())
                ->setPrenom($user->getPrenom())
                ->setNom($user->getNom())
                ->setEtatUtilisateur(EtatUtilisateur::INVITE)
                ->setNonce(VerificationEmail::createNonce())
                ->setEstVerifie(false);
    }
}