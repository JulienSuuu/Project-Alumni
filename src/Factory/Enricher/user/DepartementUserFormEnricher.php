<?php

namespace WebApp\Factory\Enricher\user;

use WebApp\Attributes\component\Enricher;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Modele\DataObject\base\BuilderInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderDepartement;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;
use WebApp\Modele\DataObject\Form\UserCreation\DepartmentCreateDtoForm;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\cache\DepartementCachedRepository;

/**
 * Enrichisseur spécialisé pour l'hydratation d'un {@see BuilderDepartement}
 * à partir d'un formulaire de création de département ({@see DepartmentCreateDtoForm}).
 *
 * Renseigne le nom du département ainsi que l'injecteur correspondant
 * ({@see DepartementInjectorInterface}) résolu via {@see Inject}.
 */
#[Enricher]
class DepartementUserFormEnricher implements UserEnricherInterface
{
    /**
     * @param DepartementInjectorInterface $injector Injecteur de département résolu depuis {@see DepartementCachedRepository}.
     */
    public function __construct(
        #[Inject(DepartementCachedRepository::class)]
        private DepartementInjectorInterface $injector
    ) {}

    /**
     * Enrichit le builder Département avec les données spécifiques du formulaire.
     *
     * @param DepartmentCreateDtoForm $user Formulaire de création de département source.
     * @param BuilderDepartement $builder Builder Département à compléter avant construction.
     */
    public function enrich(UserFormInterface $user, BuilderInterface $builder): void
    {
        $builder
            ->setNomDepartement($user->departement)
            ->setDepartementInjector($this->injector);
    }
}
