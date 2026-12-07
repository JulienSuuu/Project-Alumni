<?php

namespace WebApp\Modele\DataObject\enum;

enum EtatCandidature :string
{
  case ATTENTE = 'en attente';
  case REFUSE = 'refusée';
  case ACCEPTE = 'acceptée';
  case Doublon = 'doublon';

    public function label() : string
    {
        return match ($this) {
            self::ATTENTE => $this->value,
            self::REFUSE => 'Refusée',
            self::ACCEPTE => 'Acceptée',
            self::Doublon => "En Doublon",
        };
    }

    /**
     * @return array<string, string>
     */
    public static function forSelect() : array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
