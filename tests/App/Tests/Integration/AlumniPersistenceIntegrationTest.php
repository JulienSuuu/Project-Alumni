<?php

namespace App\Tests\Integration;

use PHPUnit\Framework\TestCase;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\Repository\base\ConnexionBaseDeDonnees;
use WebApp\Modele\Repository\utilisateur\AlumniRepository;
// Ces tests ont été généré par IA afin de gagner du temps
final class AlumniPersistenceIntegrationTest extends TestCase
{
    private ?string $alumniId = null;

    protected function setUp(): void
    {
        parent::setUp();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    protected function tearDown(): void
    {
        if ($this->alumniId !== null) {
            $pdo = ConnexionBaseDeDonnees::getPdo();
            $statement = $pdo->prepare('DELETE FROM alumni WHERE idalumni = :id');
            $statement->execute(['id' => $this->alumniId]);

            $statement = $pdo->prepare('DELETE FROM utilisateur WHERE id = :id');
            $statement->execute(['id' => $this->alumniId]);
        }

        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        parent::tearDown();
    }
}
