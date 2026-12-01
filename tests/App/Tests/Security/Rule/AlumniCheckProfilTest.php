<?php

namespace App\Tests\Security\Rule;

use DateTime;
use PHPUnit\Framework\TestCase;
use WebApp\Controlleur\ControleurUtilisateurs;
use WebApp\Modele\DataObject\entity\AlumniParcours;
use WebApp\Modele\DataObject\entity\Parcours;
use WebApp\Modele\DataObject\entity\utilisateur\Alumni;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAlumni;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\Profil\builder\ProfilBuilder;
use WebApp\Modele\Repository\base\Injector\AlumniParcoursInjectorInterface;
use WebApp\Modele\Repository\base\Injector\DepartementInjectorInterface;
use WebApp\Modele\Repository\base\Injector\DiplomeInjectorInterface;
use WebApp\Securite\Rule\AlumniWantToSeeProfile;
use WebApp\Securite\Rule\base\ProfileReadInterface;

class AlumniCheckProfilTest extends TestCase
{
    private ProfileReadInterface $rule;
    protected function setUp(): void
    {
        parent::setUp();
        $this->rule = new AlumniWantToSeeProfile();
    }


    public function test_it_allows_for_alumni_when_checking_profile_department(): void
    {
        $alumni = $this->createAlumniWithDepartement('informatique');
        $departement = new ProfilBuilder('5', Role::Departement)
            ->withDepartement(['informatique'])
            ->build();

        $result = $this->rule->verify($alumni, $departement);

        $this->assertTrue($result);
    }

    public function test_it_not_allows_for_alumni_when_checking_profile_department(): void {
        $alumni = $this->createAlumniWithDepartement('informatique');
        $departement = new ProfilBuilder('5', Role::Departement)
            ->withDepartement(['gea'])
            ->build();
        $result = $this->rule->verify($alumni, $departement);

        $this->assertFalse($result);
    }

    public function test_it_not_allows_for_alumni_when_checking_profile_admin(): void {
        $alumni = $this->createAlumniWithDepartement('informatique');
        $departement = new ProfilBuilder('5', Role::AdminSystem)
            ->build();

        $result = $this->rule->verify($alumni, $departement);

        $this->assertFalse($result);
    }

    public function test_it_not_allows_for_alumni_when_checking_another_alumni_profile(): void {
        $alumni = $this->createAlumniWithDepartement('informatique');
        $departement = new ProfilBuilder('5', Role::Alumni)
            ->build();
        $result = $this->rule->verify($alumni, $departement);

        $this->assertFalse($result);
    }

    private function createAlumniWithDepartement(string $nomDepartement): Utilisateur
    {
        $parcours = $this->createParcours($nomDepartement);

        $alumniParcours = $this->createStub(AlumniParcours::class);
        $alumniParcours->method('getParcours')->willReturn($parcours);

        $injector = $this->createStub(AlumniParcoursInjectorInterface::class);
        $injector->method('findForAlumni')
            ->willReturn([$alumniParcours]);

        return new BuilderAlumni()
            ->setId('1')
            ->setNom('Dupont')
            ->setPrenom('Jean')
            ->setEmail('jean.dupont@example.com')
            ->setRole(Role::Alumni)
            ->setEtatUtilisateur(EtatUtilisateur::ACTIF)
            ->setMotDePasse('secret')
            ->setEstVerifie(true)
            ->setDateNaissance(new DateTime('2000-01-01'))
            ->setAlumniParcoursInjector($injector)
            ->build();
    }

    private function createParcours(string $nomDepartement): Parcours
    {
        return new Parcours(
            nomParcours: 'Master MIAGE',
            nomDepartement: $nomDepartement,
            diplomeParcours: 'Master',
            description: 'Parcours de test',
            depInjector: $this->createStub(DepartementInjectorInterface::class),
            diplomeInjector: $this->createStub(DiplomeInjectorInterface::class),
        );
    }
}