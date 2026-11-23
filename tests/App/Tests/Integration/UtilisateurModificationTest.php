<?php

namespace App\Tests\Integration;

use PHPUnit\Framework\TestCase;
use WebApp\Controlleur\ControleurModification;
use WebApp\Factory\ProfilFactory;
use WebApp\Factory\UserModificationFormFactory;
use WebApp\Modele\DataObject\entity\utilisateur\builder\BuilderAdmin;
use WebApp\Modele\DataObject\enum\EtatUtilisateur;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationAlumni;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationDepartement;
use WebApp\Modele\DataObject\Form\ModificationUtilisateur\ModificationUtilisateurForm;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;
use WebApp\Manager\ProfilUpdateManager;
use WebApp\HTML\DataObject\UtilisateurService;
use WebApp\Validator\FormValidator;
// Ces tests ont été généré par IA afin de gagner du temps
final class RedirectIntercepted extends \Error
{
}

final class TestableControleurModification extends ControleurModification
{
    protected function getLayout(): string
    {
        return 'layout.php';
    }

    protected function redirect(
        string $controleur,
        string $action,
        array $params = []
    ): void {
        throw new RedirectIntercepted();
    }
}

class UtilisateurModificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    protected function tearDown(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        parent::tearDown();
    }

    public function test_basic_user_information_update(): void
    {
        $form = new ModificationUtilisateurForm();
        $form->nom = 'Nouveau nom';
        $form->prenom = 'Nouveau prénom';
        $form->email = 'nouvelle.adresse@example.com';
        $form->numTel = '0612345678';

        $validator = new FormValidator();

        $this->assertTrue($validator->validate($form));

        $user = new BuilderAdmin()
            ->setId('user-1')
            ->setNom('Ancien nom')
            ->setPrenom('Ancien prénom')
            ->setEmail('ancienne.adresse@example.com')
            ->setMotdepasse('mot-de-passe-hache')
            ->setRole(Role::AdminSystem->value)
            ->setEtatUtilisateur(EtatUtilisateur::ACTIF->value)
            ->setTelephone('0600000000')
            ->setPhotoprofil(null)
            ->build();

        $user->updateDetails([
            'nom' => 'Nouveau nom',
            'prenom' => 'Nouveau prénom',
            'email' => $form->email,
            'numTel' => $form->numTel,
        ]);

        $this->assertSame('Nouveau nom', $user->getNom());
        $this->assertSame('Nouveau prénom', $user->getPrenom());
        $this->assertSame('nouvelle.adresse@example.com', $user->getEmail());
        $this->assertSame('0612345678', $user->getNumeroTelephone());
    }

    public function test_invalid_email_prevents_basic_update(): void
    {
        $form = new ModificationUtilisateurForm();
        $form->email = 'adresse-invalide';

        $validator = new FormValidator();

        $this->assertFalse($validator->validate($form));
        $this->assertArrayHasKey('email', $validator->getErrors());
    }

    public function test_modifier_profil_forwards_alumni_data(): void
    {
        $post = [
            'id' => 'alumni-1',
            'nom' => 'Dupont',
            'prenom' => 'Alice',
            'email' => 'alice@example.com',
            'numTel' => '0612345678',
            'photoProfil' => '/photos/alice.jpg',
            'dateNaissance' => '1998-04-12',
            'departement' => 'Informatique',
            'numEtudiant' => '12345678',
            'diplome' => 'BUT',
            'parcours' => 'Informatique',
            'anneeObtention' => '2024',
            'statutPro' => 'Developpeuse',
            'lienLinkedin' => 'https://linkedin.com/in/alice',
            'emailSecondaire' => 'alice.secondaire@example.com',
            'nomUsage' => 'Martin',
            'disponibilites' => ['mentorat', 'jury'],
        ];

        $expectedData = array_map(
            static fn ($value) => is_array($value) ? $value : trim($value),
            $post
        );

        $targetUser = $this->createMock(
            \WebApp\Modele\DataObject\entity\utilisateur\Alumni::class
        );
        $targetUser->method('getRole')->willReturn(Role::Alumni);
        $targetUser->expects($this->once())
            ->method('updateDetails')
            ->with($expectedData);

        $currentUser = $this->createMock(
            \WebApp\Modele\DataObject\entity\utilisateur\AdminSysteme::class
        );

        $service = $this->createMock(UtilisateurService::class);
        $service->expects($this->exactly(2))
            ->method('getUtilisateurById')
            ->willReturnOnConsecutiveCalls($targetUser, $currentUser);
        $service->expects($this->once())
            ->method('updateUtilisateur')
            ->with($targetUser);

        $profile = $this->createMock(ProfilInterface::class);
        $factory = $this->createMock(ProfilFactory::class);
        $factory->expects($this->once())
            ->method('createFromUser')
            ->with($targetUser)
            ->willReturn($profile);

        $manager = $this->createMock(ProfilUpdateManager::class);
        $manager->expects($this->once())
            ->method('execute')
            ->with($currentUser, $profile)
            ->willReturn(true);

        $validator = $this->createMock(FormValidator::class);
        $validator->expects($this->once())
            ->method('validateWithException')
            ->with($this->callback(
                function (object $form) use ($post): bool {
                    return $form instanceof ModificationAlumni
                        && $form->nom === $post['nom']
                        && $form->prenom === $post['prenom']
                        && $form->email === $post['email']
                        && $form->numTel === $post['numTel']
                        && $form->statutPro === $post['statutPro']
                        && $form->lienLinkedin === $post['lienLinkedin']
                        && $form->emailSecondaire === $post['emailSecondaire']
                        && $form->nomUsage === $post['nomUsage']
                        && $form->disponibilites === $post['disponibilites'];
                }
            ));

        $form = new ModificationAlumni();
        $form->nom = $post['nom'];
        $form->prenom = $post['prenom'];
        $form->email = $post['email'];
        $form->numTel = $post['numTel'];
        $form->statutPro = $post['statutPro'];
        $form->lienLinkedin = $post['lienLinkedin'];
        $form->emailSecondaire = $post['emailSecondaire'];
        $form->nomUsage = $post['nomUsage'];
        $form->disponibilites = $post['disponibilites'];

        $modifFactory = $this->createMock(UserModificationFormFactory::class);
        $modifFactory->expects($this->once())
            ->method('updateFromRequest')
            ->with($post, Role::Alumni)
            ->willReturn($form);

        $_SESSION['utilisateur'] = ['id' => 'admin-1'];
        $_POST = $post;

        $controller = new TestableControleurModification(
            $service,
            $factory,
            $modifFactory,
            $manager,
            $validator
        );

        $this->expectException(RedirectIntercepted::class);
        $controller->modifierProfil();
    }

    public function test_modifier_profil_forwards_department_data(): void
    {
        $_POST = [
            'id' => 'department-admin-1',
            'nom' => 'Durand',
            'prenom' => 'Bob',
            'email' => 'bob@example.com',
            'numTel' => '0612345678',
            'photoProfil' => '',
            'departement' => 'Informatique',
        ];

        $targetUser = $this->createMock(
            \WebApp\Modele\DataObject\entity\utilisateur\AdminDepartement::class
        );
        $targetUser->method('getRole')->willReturn(Role::Departement);
        $targetUser->expects($this->once())
            ->method('updateDetails')
            ->with($this->callback(
                static fn (array $data): bool =>
                    $data['departement'] === 'Informatique'
            ));

        $currentUser = $this->createMock(
            \WebApp\Modele\DataObject\entity\utilisateur\AdminSysteme::class
        );
        $service = $this->createMock(UtilisateurService::class);
        $service->method('getUtilisateurById')
            ->willReturnOnConsecutiveCalls($targetUser, $currentUser);
        $service->expects($this->once())
            ->method('updateUtilisateur')
            ->with($targetUser);

        $profile = $this->createMock(ProfilInterface::class);
        $factory = $this->createMock(ProfilFactory::class);
        $factory->method('createFromUser')->willReturn($profile);

        $manager = $this->createMock(ProfilUpdateManager::class);
        $manager->method('execute')->willReturn(true);

        $validator = $this->createMock(FormValidator::class);
        $validator->expects($this->once())
            ->method('validateWithException')
            ->with($this->isInstanceOf(ModificationDepartement::class));

        $form = new ModificationDepartement();
        $form->nom = $_POST['nom'];
        $form->prenom = $_POST['prenom'];
        $form->email = $_POST['email'];
        $form->numTel = $_POST['numTel'];
        $form->departement = $_POST['departement'];

        $modifFactory = $this->createMock(UserModificationFormFactory::class);
        $modifFactory->expects($this->once())
            ->method('updateFromRequest')
            ->with($_POST, Role::Departement)
            ->willReturn($form);

        $_SESSION['utilisateur'] = ['id' => 'admin-1'];

        $controller = new TestableControleurModification(
            $service,
            $factory,
            $modifFactory,
            $manager,
            $validator
        );

        $this->expectException(RedirectIntercepted::class);
        $controller->modifierProfil();
    }
}
