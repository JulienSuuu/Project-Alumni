<?php

namespace App\Tests\Security\Rule;

use PHPUnit\Framework\TestCase;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\entity\utilisateur\base\UserInterface;
use WebApp\Securite\Rule\SelfRule;

class SelfRuleTest extends TestCase
{
    public function test_it_allows_user_accessing_own_resource(): void
    {
        $user = $this->createMock(UserInterface::class);
        $target = $this->createMock(DataObjectInterface::class);

        $user->method('getId')->willReturn("42");
        $target->expects($this->once())
            ->method("hasId")
            ->with("42")
            ->willReturn(true);


        $rule = new SelfRule();

        $this->assertTrue($rule->verify($user, $target));
    }
}