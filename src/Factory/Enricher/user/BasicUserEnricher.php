<?php

namespace WebApp\Factory\Enricher\user;

use Random\RandomException;
use WebApp\Attributes\component\Enricher;
use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Lib\MotDePasse;
use WebApp\Lib\UuidGenerator;
use WebApp\Lib\VerificationEmail;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use const http\Client\Curl\VERSIONS;

#[Enricher]
class BasicUserEnricher implements UserEnricherInterface
{
    /**
     * @param object $user
     * @param BuilderUtilisateur $builder
     * @return void
     * @throws RandomException
     */
    function enrich(object $user, BuilderInterface $builder): void
    {
        if($user instanceof UserCreateDtoForm && $builder instanceof BuilderUtilisateur){
            $builder
                ->setId(UuidGenerator::guidv4())
                ->setRole($user->getRole())
                ->setEmail($user->email)
                ->setPrenom($user->prenom)
                ->setNom($user->nom)
                ->setEtatUtilisateur(EtatUtilisateur::INVITE)
                ->setNonce(VerificationEmail::createNonce())
                ->setEstVerifie(false);


        }
    }
}