<?php

namespace WebApp\Factory\UserFactory\base;

/**
 * Contrat marqueur spécialisant {@see UserFactoryInterface} pour les factories
 * dédiées à la création de nouveaux utilisateurs.
 *
 * Permet de distinguer ou d'injecter spécifiquement les factories de création
 * au sein du conteneur d'injection de dépendances.
 */
interface UserCreateFactoryInterface extends UserFactoryInterface
{
}
