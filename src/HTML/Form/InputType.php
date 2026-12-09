<?php

namespace WebApp\HTML\Form;

enum InputType: string
{
    case Text = 'text';
    case Email = 'email';
    case Date = 'date';
    case Number = 'number';
    case Select = 'select';
    case Tel = 'telephone';
    case Password = 'password';
    case File = 'file';
    case CheckboxGroup = 'checkbox_group';
    case Url = 'url';
}
