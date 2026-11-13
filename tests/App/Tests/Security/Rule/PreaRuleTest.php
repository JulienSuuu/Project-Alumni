<?php

namespace App\Tests\Security\Rule;

use PHPUnit\Framework\TestCase;
use WebApp\Modele\DataObject\base\RoleAwareInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Modele\DataObject\enum\Role;
use WebApp\Securite\Rule\PreaRule;

class PreaRuleTest extends TestCase
{
    public function test_it_allows_access_when_user_is_prea_and_target_is_not(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(RoleAwareInterface::class);


        //utilisateur ayant le role préa
        $user->expects($this->once())
            ->method('hasRole')
            ->with(Role::PREA)
            ->willReturn(true);

        //target n'ayant pas le role préa
        $target->expects($this->once())
            ->method('hasRole')
            ->with(Role::PREA)
            ->willReturn(false);

        $rule = new PreaRule();

        $this->assertTrue($rule->verify($user, $target));
    }

    public function test_it_denies_access_when_user_is_not_prea(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(RoleAwareInterface::class);

        //user n'ayant aps le rôle préa
        $user->expects($this->once())
            ->method('hasRole')
            ->with(Role::PREA)
            ->willReturn(false);

        $rule = new PreaRule();

        $this->assertFalse($rule->verify($user, $target));
    }

    public function test_it_denies_access_when_target_is_also_prea(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(RoleAwareInterface::class);

        //user ayant le rôle préa
        $user->expects($this->once())
            ->method('hasRole')
            ->with(Role::PREA)
            ->willReturn(true);

        //target ayant le role préa
        $target->expects($this->once())
            ->method('hasRole')
            ->with(Role::PREA)
            ->willReturn(true);

        $rule = new PreaRule();

        $this->assertFalse($rule->verify($user, $target));
    }
}