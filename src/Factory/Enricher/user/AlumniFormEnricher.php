<?php

namespace WebApp\Factory\Enricher\user;

use WebApp\Attributes\component\Enricher;
use WebApp\Attributes\Inject;
use WebApp\Factory\Enricher\base\UserEnricherInterface;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderUtilisateur;
use WebApp\Modele\DataObject\Form\base\UserFormInterface;
use WebApp\Modele\DataObject\Form\UserCreation\AlumniCreateDtoForm;
use WebApp\Modele\Repository\AlumniParcoursRepository;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;

/**
 * Enrichisseur spécialisé pour l'hydratation d'un {@see BuilderAlumni}
 * à partir d'un formulaire de création Alumni ({@see AlumniCreateDtoForm}).
 *
 * Renseigne la date de naissance, le numéro étudiant ainsi que l'injecteur
 * de parcours ({@see AlumniParcoursInjectorInterface}) résolu via {@see Inject}.
 */
#[Enricher]
class AlumniFormEnricher implements UserEnricherInterface
{
    /**
     * @param AlumniParcoursInjectorInterface $injector Injecteur de parcours résolu depuis {@see AlumniParcoursRepository}.
     */
    public function __construct(
        #[Inject(AlumniParcoursRepository::class)]
        private AlumniParcoursInjectorInterface $injector
    ) {}

    /**
     * Enrichit le builder Alumni avec les données spécifiques du formulaire.
     *
     * @param AlumniCreateDtoForm $user Formulaire de création Alumni source.
     * @param BuilderAlumni $builder Builder Alumni à compléter avant construction.
     */
    public function enrich(UserFormInterface $user, BuilderUtilisateur $builder): void
    {
        $builder
            ->setDateNaissance($user->dateNaissance)
            ->setNumEtudiant($user->numEtudiant)
            ->setAlumniParcoursInjector($this->injector);
    }
}
