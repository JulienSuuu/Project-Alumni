<?php

namespace WebApp\Factory\UserFactory;

use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Factory\UserFactory\base\UserFactoryInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;

/**
 * Classe de base implémentant le patron Template Method pour {@see UserFactoryInterface}.
 *
 * Orchestre la construction d'une entité {@see Utilisateur} en récupérant le builder
 * et les enrichisseurs fournis par la sous-classe, en appliquant chaque enrichissement
 * sur le formulaire puis en finalisant l'objet via {@see BuilderUtilisateur::build()}.
 */
abstract class AbstractUserFactory implements UserFactoryInterface
{
    /**
     * Construit et retourne une entité utilisateur à partir du formulaire fourni.
     *
     * Méthode finale garantissant l'ordre d'exécution : résolution des enrichisseurs,
     * instanciation du builder, application séquentielle de {@see UserEnricherInterface::enrich()}
     * puis assemblage final.
     *
     * @param UserFormInterface $createDtoForm DTO contenant les données issues du formulaire.
     *
     * @return Utilisateur Entité utilisateur construite et enrichie.
     */
    public final function createFromForm(UserFormInterface $createDtoForm): Utilisateur
    {
        $enrichers = $this->getEnrichers();
        $builder = $this->getBuilder();

        foreach ($enrichers as $enricher) {
            $enricher->enrich($createDtoForm, $builder);
        }

        return $builder->build();
    }

    /**
     * Retourne la liste ordonnée des enrichisseurs à appliquer au builder.
     *
     * @return list<UserEnricherInterface> Enrichisseurs exécutés séquentiellement.
     */
    abstract function getEnrichers(): array;

    /**
     * Retourne l'instance de builder utilisée pour assembler l'entité cible.
     *
     * @return BuilderUtilisateur Builder initialisé pour le type d'utilisateur attendu.
     */
    abstract function getBuilder(): BuilderUtilisateur;
}
