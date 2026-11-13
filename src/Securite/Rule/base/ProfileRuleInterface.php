<?php

namespace WebApp\Securite\Rule\base;
use WebApp\Modele\DataObject\base\DataObjectInterface;
use WebApp\Modele\DataObject\security\Profil\ProfilInterface;

/**
 * @template-extends RuleInterface<ProfilInterface|DataObjectInterface>
 */
interface ProfileRuleInterface extends RuleInterface
{

}