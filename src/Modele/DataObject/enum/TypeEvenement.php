<?php

namespace WebApp\Modele\DataObject\enum;

enum TypeEvenement :string
{
	case TAB_RONDE = 'table_ronde';
	case CONFERENCE = 'conference';
	case INTERVENTION = 'intervention';
	case FORUM = 'forum';
}