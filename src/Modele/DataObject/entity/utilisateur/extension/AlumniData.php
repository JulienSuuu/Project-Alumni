<?php

namespace WebApp\Modele\DataObject\entity\utilisateur\extension;

use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\Repository\base\Injector\AArchiverInjectorInterface;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;
use WebApp\Modele\Repository\base\Injector\ParcoursInjectorInterface;

readonly class AlumniData extends UtilisateurData
{

    private ?string $departements;

    /** @var AlumniParcours[] */
    private array $parcoursList;

    public function __construct(array $data, private AlumniParcoursInjectorInterface $injector,private AArchiverInjectorInterface $AArchiverInjector)
    {
        parent::__construct($data,$this->AArchiverInjector);
        $this->departements = isset($data['departements']) && trim((string) $data['departements']) !== ''
            ? (string) $data['departements']
            : null;

        $loaded = $this->injector->findForAlumni($this->getId());
        $this->parcoursList = $loaded;
    }

    public function getDepartements(): ?string
    {
        return $this->departements;
    }

    public function getNumEtudiant() : ?int {
        return $this->getData()['numetudiant'];
    }

    public function getDateNaissance() : ?\DateTime {
        return $this->getFromData('datenaissance');
    }

    /**
     * @return AlumniParcours[]
     */
    public function getParcoursList(): array
    {
        return $this->parcoursList;
    }
}