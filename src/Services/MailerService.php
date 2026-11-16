<?php

namespace WebApp\Services;

use WebApp\Attributes\component\Service;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Services\base\MailerServiceInterface;


#[Service]
class MailerService implements MailerServiceInterface
{

     private function envoyer(string $destinataire, string $sujet, string $message) : bool
    {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: no-reply@reseau-alumni.fr" . "\r\n";

        return mail($destinataire, $sujet, $message, $headers);
    }

    public function envoyerMailSuivieCandidature(CandidatureDTO $candidature, string $departement) : bool {
        $sujet = "Suivi de votre candidature";

        $baseUrl = UrlService::baseUrl();
        $urlSuivi = $baseUrl . UrlService::generateUrl("candidature", "suivie", params: ["token" => $candidature->tokenAccess]);

        $message = '
    <div style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #004085; margin-bottom: 20px;">Plateforme ALUMNI</h2>
        
        <p>Bonjour <strong>' . htmlspecialchars($candidature->prenomCandidat) . '</strong>,</p>
        
        <p>Vous avez déposé une candidature. Le département <strong>' . htmlspecialchars($departement) . '</strong> se chargera de valider votre demande.</p>
        
        <p>Vous pouvez suivre l\'état d\'avancement de votre dossier à tout moment en cliquant sur le lien ci-dessous :</p>
        
        <p style="margin: 30px 0;">
            <a href="' . htmlspecialchars($urlSuivi) . '" target="_blank" style="background-color: #0056b3; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold;">Suivre ma candidature</a>
        </p>
        
        <p style="font-size: 13px; color: #666666;">Conservez précieusement ce lien.</p>
        
        <hr style="border: none; border-top: 1px solid #eaeaea; margin: 30px 0;">
        
        <p style="font-size: 14px; color: #333333;">Cordialement,<br><strong>L\'équipe PREA</strong></p>
    </div>';

        return $this->envoyer($candidature->email, $sujet, $message);
    }


    public function envoyerMailA2F(string $destinataire, $code, $expireAt): bool
    {
        $sujet = "Votre code de double authentification (A2F)";
        $message = "
        <html>
        <head><title>Code A2F</title></head>
        <body>
            <h2>Authentification à deux facteurs</h2>
            <p>Voici votre code de validation à usage unique :</p>
            <h1 style='color: #007bff; letter-spacing: 2px;'>$code</h1>
            <p>Ce code expirera dans 2 minutes.</p>
        </body>
        </html>
    ";

        return $this->envoyer($destinataire, $sujet, $message);
    }

    public static function sendVerificationEmail(Entity $objet) : void {
        $destinataire = $objet->email;
        $nonce=$objet->getNonce();
        $sujet = "Confirmation de votre email";
        $enTete="Content-type:text/html;charset=UTF-8\r\n";
        $url=UrlService::generateUrl("candidature", "verifierMail", params : ["nonce" => $nonce]);
        $corpEmail = "<a href=\"$url\">Validation de votre email</a>";
        mail($destinataire, $sujet, $corpEmail, $enTete);
    }
}