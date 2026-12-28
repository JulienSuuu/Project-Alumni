<?php

namespace WebApp\Modele\Repository\builder;

/**
 * Contrat commun des constructeurs et décorateurs de requêtes SQL paramétrées
 * @template B of SqlQueryInterface
 */
interface SqlQueryInterface
{
    /**
     * Retourne l'instance courante typée selon le template `B`.
     *
     * @return B
     */
    public function self(): SqlQueryInterface;

    /**
     * Assemble la requête `SELECT` ainsi que le tableau de paramètres nommés PDO associés.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function build(): array;

    /**
     * Assemble la requête de comptage (`COUNT`) ainsi que le tableau de paramètres nommés PDO associés.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    public function buildCount(): array;
}
