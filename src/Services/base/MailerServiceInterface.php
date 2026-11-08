<?php

namespace WebApp\Services\base;

use WebApp\Modele\DataObject\entity\CandidatureDTO;

interface MailerServiceInterface
{
    public function envoyerMailSuivieCandidature(CandidatureDTO $candidature, string $departement): bool;
    public function envoyerMailA2F(string $destinataire, string $code, string $expireAt): bool;
}