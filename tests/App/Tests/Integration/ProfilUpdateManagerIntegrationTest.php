<?php

namespace App\Tests\Integration;

use PHPUnit\Framework\TestCase;
use WebApp\Loader\Registry\ComponentRegistry;
use WebApp\Loader\ServiceLoader;
use WebApp\Manager\ProfilUpdateManager;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\base\RoleAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;
use WebApp\Securite\Rule\AdminRule;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;
use WebApp\Securite\Rule\SelfRule;

class ProfilUpdateManagerIntegrationTest extends TestCase
{
    private ProfilUpdateManager $manager;
    private ServiceLoader $container;

    protected function setUp(): void
    {
        parent::setUp();

        $isDebug = true;
        $srcPath = __DIR__ . '/../../../../src';
        $cacheDir = __DIR__ . '/../../../../var/cache';

        $registry = new ComponentRegistry($isDebug, $srcPath, $cacheDir);
        $this->container = new ServiceLoader();
        $this->container->set(ComponentRegistry::class, $registry);

        $this->manager = $this->container->get(ProfilUpdateManager::class);
    }

    public function test_it_allows_access_immediately_for_admin(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(DataObjectInterface::class);

        $user->method('hasRole')->with(Role::AdminSystem)->willReturn(true);

        $result = $this->manager->execute($user, $target);

        $this->assertTrue($result);
    }

    public function test_it_short_circuits_on_first_matching_rule(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(DataObjectInterface::class);

        $firstRule = $this->createMock(ProfileUpdateRuleInterface::class);
        $firstRule->expects($this->once())
            ->method('verify')
            ->willReturn(true);

        $secondRule = $this->createMock(ProfileUpdateRuleInterface::class);
        $secondRule->expects($this->never())
            ->method('verify');

        $manager = new ProfilUpdateManager([$firstRule, $secondRule]);

        $result = $manager->execute($user, $target);

        $this->assertTrue($result);
    }

    public function test_it_short_circuits_on_second_matching_rule(): void {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(DataObjectInterface::class);

        $firstRule = $this->createMock(ProfileUpdateRuleInterface::class);
        $firstRule->expects($this->once())
            ->method('verify')
            ->willReturn(false);

        $secondRule = $this->createMock(ProfileUpdateRuleInterface::class);
        $secondRule->expects($this->once())
            ->method('verify')
            ->willReturn(true);

        $thirdRule = $this->createMock(ProfileUpdateRuleInterface::class);
        $thirdRule->expects($this->never())
            ->method('verify');

        $manager = new ProfilUpdateManager([$firstRule, $secondRule, $thirdRule]);

        $result = $manager->execute($user, $target);

        $this->assertTrue($result);
    }

    public function test_rules_are_loaded_in_correct_priority_order(): void
    {
        $rules = $this->manager->getRules();

        $this->assertNotEmpty($rules);
        $this->assertInstanceOf(AdminRule::class, $rules[0]);
        $this->assertInstanceOf(SelfRule::class, $rules[1]);
    }

    public function test_it_denies_access_when_no_rule_matches(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(ProfilInterface::class);

        $user->method('hasRole')->willReturn(false);
        $target->method('hasRole')->willReturn(false);

        $user->method('getId')->willReturn("1");
        $target->method('hasId')->willReturn(false);

        $result = $this->manager->execute($user, $target);

        $this->assertFalse($result);
    }
}