<?php

namespace WebApp\Manager;

use WebApp\Attributes\InjectArray;
use WebApp\Securite\Rule\base\ProfileReadInterface;

#[\WebApp\Attributes\component\Manager]
class ProfileReadManager extends AbstractManager
{
    public function __construct(
        #[InjectArray(ProfileReadInterface::class)] array $rules)
    {
        parent::__construct($rules);
    }
}