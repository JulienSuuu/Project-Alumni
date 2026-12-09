<?php

declare(strict_types=1);

namespace WebApp\HTML\Form;

enum ConstraintType: string
{
    case REQUIRE = 'required';
    case MAX_LENGTH = 'maxlength';
    case MIN_LENGTH = 'minlength';
    case PATTERN = 'pattern';
    case MIN = 'min';
    case MAX = 'max';
    case ACCEPT = 'accept';
}