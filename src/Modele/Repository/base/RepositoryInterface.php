<?php

namespace WebApp\Modele\Repository\base;

use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\Repository\base\Injector\FindInjectorInterface;
use WebApp\Modele\Repository\base\Savor\Savor;

/**
 * Contrat principal des dépôts d'entités `E`, composant la sauvegarde ({@see Savor}),
 * la mise à jour ({@see UpdatableRepository}), l'injection de recherche ({@see FindInjectorInterface})
 * ainsi que la suppression et la lecture globale.
 *
 * @template E of Entity
 * @template-extends Savor<E>
 * @template-extends UpdatableRepository<E>
 * @template-extends FindInjectorInterface<E>
 */
interface RepositoryInterface extends Savor, UpdatableRepository, FindInjectorInterface
{
    /**
     * Supprime l'entité fournie du dépôt.
     *
     * @param E $entity Entité à supprimer.
     *
     * @return mixed
     */
    function delete(Entity $entity);

    /**
     * Supprime un enregistrement à partir de sa clé primaire.
     *
     * @param int|string $key Valeur de clé primaire.
     *
     * @return mixed
     */
    function deleteFromPrimaryKey(int|string $key);

    /**
     * Récupère l'ensemble des entités du dépôt.
     *
     * @return list<E>
     */
    function findAll(): array;
}
