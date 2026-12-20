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

/**
 * Enrichisseur de base pour l'initialisation d'un {@see BuilderUtilisateur}
 * à partir d'un formulaire utilisateur ({@see UserFormInterface}).
 *
 * Renseigne l'identifiant UUID, le rôle, l'identité, l'état initial
 * ({@see EtatUtilisateur::INVITE}), le nonce de vérification d'email et le statut
 * non vérifié.
 */
#[Enricher]
class BasicUserEnricher implements UserEnricherInterface
{
    /**
     * Hydrate les propriétés communes d'un utilisateur nouvellement créé.
     *
     * @param UserFormInterface $user Formulaire source fournissant les informations de base.
     * @param BuilderUtilisateur $builder Builder utilisateur à initialiser avant construction.
     *
     * @throws RandomException Si la génération de l'UUID échoue.
     */
    public function enrich(UserFormInterface $user, BuilderInterface $builder): void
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
