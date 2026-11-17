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

    public function test_alumni_modification_is_persisted_in_database(): void
    {
        $this->alumniId = UuidGenerator::guidv4();
        $repository = new AlumniRepository();
        $pdo = ConnexionBaseDeDonnees::getPdo();

        $statement = $pdo->prepare(
            'INSERT INTO utilisateur
                (id, nom, prenom, email, motdepasse, numtelephone, photoprofil, roleutilisateur, etatu)
             VALUES
                (:id, :nom, :prenom, :email, :motdepasse, :telephone, :photo, :role, :etat)'
        );
        $statement->execute([
            'id' => $this->alumniId,
            'nom' => 'Nom initial',
            'prenom' => 'Prenom initial',
            'email' => 'alumni-initial@example.com',
            'motdepasse' => 'mot-de-passe-hache',
            'telephone' => '0600000000',
            'photo' => null,
            'role' => Role::Alumni->value,
            'etat' => EtatUtilisateur::ACTIF->value,
        ]);

        $statement = $pdo->prepare(
            'INSERT INTO alumni
                (idalumni, numetudiant, lienlinkedin, statutactuel, dispomentorat,
                 dispotemoignage, dispojury, disporecrutement, datenaissance, nomusage, emailsecondaire)
             VALUES
                (:id, :numetudiant, :linkedin, :statut, FALSE, FALSE, FALSE, FALSE,
                 :date_naissance, :nom_usage, :email_secondaire)'
        );
        $statement->execute([
            'id' => $this->alumniId,
            'numetudiant' => 12345678,
            'linkedin' => 'https://linkedin.com/in/initial',
            'statut' => 'Etudiant',
            'date_naissance' => '1998-04-12',
            'nom_usage' => 'Nom initial',
            'email_secondaire' => 'secondaire-initial@example.com',
        ]);

        $alumni = $repository->findByPrimaryKey($this->alumniId);

        $alumni->updateDetails([
            'nom' => 'Nom modifie',
            'prenom' => 'Prenom modifie',
            'email' => 'alumni-modifie@example.com',
            'numTel' => '0612345678',
            'photoProfil' => '/photos/modifie.jpg',
            'numEtudiant' => '87654321',
            'lienLinkedin' => 'https://linkedin.com/in/modifie',
            'statutPro' => 'Developpeur',
            'dateNaissance' => '1999-05-13',
            'nomUsage' => 'Nom usage',
            'emailSecondaire' => 'secondaire-modifie@example.com',
            'disponibilites' => [
                'mentorat' => 'on',
                'jury' => 'on',
            ],
        ]);

        $repository->update($alumni);
        $reloaded = $repository->findByPrimaryKey($this->alumniId);

        self::assertSame('Nom modifie', $reloaded->getNom());
        self::assertSame('Prenom modifie', $reloaded->getPrenom());
        self::assertSame('alumni-modifie@example.com', $reloaded->getEmail());
        self::assertSame('0612345678', $reloaded->getNumeroTelephone());
        self::assertSame(87654321, $reloaded->getNumEtudiant());
        self::assertSame('Developpeur', $reloaded->getStatutActuel());
        self::assertSame('https://linkedin.com/in/modifie', $reloaded->getLienLinkedin());
        self::assertSame('1999-05-13', $reloaded->getDatenaissance()->format('Y-m-d'));
        self::assertSame('Nom usage', $reloaded->getNomusage());
        self::assertSame('secondaire-modifie@example.com', $reloaded->getEmailSecondaire());
        self::assertTrue($reloaded->isDispomentorat());
        self::assertFalse($reloaded->isDispoTemoignage());
        self::assertTrue($reloaded->isDispojury());
        self::assertFalse($reloaded->isDisporecrutement());
    }
}
