<?php

namespace App\Tests\Security\Rule;

use PHPUnit\Framework\TestCase;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Securite\Rule\AdminRule;

class AdminRuleTest extends TestCase
{
    public function test_it_allows_admin_user(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(DataObjectInterface::class);
        $user->expects($this->once())
            ->method('hasRole')
            ->with(Role::AdminSystem)
            ->willReturn(true);

        $rule = new AdminRule();

        $this->assertTrue($rule->verify($user, $target));
    }

    public function test_it_returns_denies_for_non_admin(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(DataObjectInterface::class);

        $user->expects($this->once())
            ->method('hasRole')
            ->with(Role::AdminSystem)
            ->willReturn(false);

        $rule = new AdminRule();

        $this->assertFalse($rule->verify($user, $target));
    }
}