<?php

namespace WebApp\Modele\DataObject\entity;

use WebApp\Modele\DataObject\entity\base\Entity;

readonly class A2FDto implements Entity
{
    readonly \DateTime $expireAt;

    function __construct(public string $id, public string $utilisateurId, public string $appareil, string $expiresAt)
    {
        $this->expireAt = date_create($expiresAt);
    }

    public function getId(): string|int
    {
        return $this->id;
    }
}