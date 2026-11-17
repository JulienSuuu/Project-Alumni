<?php

namespace WebApp\Services\base;

use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;

interface MailerServiceInterface
{
    public function envoyerMailSuivieCandidature(CandidatureDTO $candidature, string $departement): bool;
    public function envoyerMailA2F(string $destinataire, string $code, string $expireAt): bool;
    public function sendCreateMail(Utilisateur $utilisateur, string $motDePasseClair) : bool;
    public function sendDeleteMail(Utilisateur $utilisateur) : bool;
    public function envoyerMailInvitationAlumni(string $destinataire, string $prenom, string $motDePasseTemporaire): bool;
    public function envoyerMailFusionDoublon(string $destinataire, string $prenom, string $diplome, string $parcours): bool;
}