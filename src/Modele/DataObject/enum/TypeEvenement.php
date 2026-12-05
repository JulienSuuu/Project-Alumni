<?php

namespace WebApp\Modele\DataObject\enum;

enum TypeEvenement :string
{
    case TAB_RONDE = 'Table Ronde';
    case CONFERENCE = 'Conférence';
    case INTERVENTION = 'Intervention';
    case FORUM = 'Forum';

}