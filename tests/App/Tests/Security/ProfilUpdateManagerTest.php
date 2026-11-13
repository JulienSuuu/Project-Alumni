<?php

namespace App\Tests\Security;

use PHPUnit\Framework\TestCase;
use WebApp\Manager\ProfilUpdateManager;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Rule\base\ProfileUpdateRuleInterface;

class ProfilUpdateManagerTest extends TestCase
{
    public function test_it_stops_chain_on_first_matching_rule(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(DataObjectInterface::class);

        $adminRule = $this->createMock(ProfileUpdateRuleInterface::class);
        $adminRule->expects($this->once())
            ->method('verify')
            ->with($user, $target)
            ->willReturn(true);

        $nextRule = $this->createMock(ProfileUpdateRuleInterface::class);
        $nextRule->expects($this->never())->method('verify');

        $manager = new ProfilUpdateManager([$adminRule, $nextRule]);

        $this->assertTrue($manager->execute($user, $target));
    }
}