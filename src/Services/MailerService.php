<?php

namespace WebApp\Services;

use WebApp\Attributes\component\Service;
use WebApp\Attributes\Value;
use WebApp\Modele\DataObject\entity\base\Entity;
use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Services\base\MailerServiceInterface;


#[Service]
class MailerService implements MailerServiceInterface
{


    public function __construct(#[Value("webInfo")] private bool $webInfo = false)
    {
    }

    private function envoyer(string $destinataire, string $sujet, string $message) : bool
    {

        if ($this->webInfo && str_contains($destinataire, '@')) {
            $localPart = explode('@', $destinataire, 2)[0];
            $destinataire = $localPart . '@yopmail.com';
        }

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
        <html lang=fr>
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
        $baseUrl = UrlService::baseUrl();
        $url = $baseUrl . UrlService::generateUrl("candidature", "verifierMail", params : ["nonce" => $nonce]);
        $corpEmail = "<a href=\"$url\">Validation de votre email</a>";
        mail($destinataire, $sujet, $corpEmail, $enTete);
    }

    public static function verifierEmailUtilisateur(Entity $objet) : void {
        $destinataire = $objet->getEmail();
        $nonce=$objet->getNonce();
        $sujet = "Confirmation de votre email";
        $enTete="Content-type:text/html;charset=UTF-8\r\n";
        $baseUrl = UrlService::baseUrl();
        $url = $baseUrl . UrlService::generateUrl("mail", "verification", params : ["nonce" => $nonce]);
        $corpEmail = "<a href=\"$url\">Validation de votre email</a>";
        mail($destinataire, $sujet, $corpEmail, $enTete);
    }

    public function sendCreateMail(Utilisateur $utilisateur, string $motDePasseClair): bool
    {
        $sujet = "Création de votre compte - Plateforme ALUMNI";

        $message = '
    <div style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #004085; margin-bottom: 20px;">Plateforme ALUMNI</h2>
        
        <p>Bonjour <strong>' . htmlspecialchars($utilisateur->getPrenom()) . ' ' . htmlspecialchars($utilisateur->getNom()) . '</strong>,</p>
        
        <p>Votre compte '. htmlspecialchars(strtolower($utilisateur->getRole()->name)) .' a été créé avec succès sur la plateforme. Voici vos informations de connexion provisoires :</p>
        
        <div style="background-color: #f8f9fa; border-left: 4px solid #0056b3; padding: 15px; margin: 20px 0;">
            <p style="margin: 0 0 10px 0;"><strong>Login :</strong> ' . htmlspecialchars($utilisateur->getEmail()) . '</p>
            <p style="margin: 0;"><strong>Mot de passe temporaire :</strong> <span style="font-family: monospace; background-color: #e9ecef; padding: 2px 6px; border-radius: 3px; font-weight: bold;">' . htmlspecialchars($motDePasseClair) . '</span></p>
        </div>

        <p>Nous vous conseillons de modifier votre mot de passe dès votre première connexion.</p>
        
        <hr style="border: none; border-top: 1px solid #eaeaea; margin: 30px 0;">
        
        <p style="font-size: 14px; color: #333333;">Cordialement,<br><strong>L\'équipe PREA</strong></p>
    </div>';

        return $this->envoyer($utilisateur->getEmail(), $sujet, $message);
    }

    public function sendDeleteMail(Utilisateur $utilisateur): bool
    {
        $sujet = "Suppression de votre compte - Plateforme ALUMNI";

        $message = '
    <div style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #004085; margin-bottom: 20px;">Plateforme ALUMNI</h2>
        
        <p>Bonjour <strong>' . htmlspecialchars($utilisateur->getPrenom()) . ' ' . htmlspecialchars($utilisateur->getNom()) . '</strong>,</p>
        
        <p>Nous vous informons que votre compte associé à l\'adresse <strong>' . htmlspecialchars($utilisateur->getEmail()) . '</strong> a été supprimé de la plateforme.</p>
        
        <div style="background-color: #f8f9fa; border-left: 4px solid #dc3545; padding: 15px; margin: 20px 0;">
            <p style="margin: 0; color: #721c24;">Si vous pensez qu\'il s\'agit d\'une erreur ou si vous avez des questions, veuillez contacter l\'administrateur du réseau.</p>
        </div>
        
        <hr style="border: none; border-top: 1px solid #eaeaea; margin: 30px 0;">
        
        <p style="font-size: 14px; color: #333333;">Cordialement,<br><strong>L\'équipe PREA</strong></p>
    </div>';

        return $this->envoyer($utilisateur->getEmail(), $sujet, $message);
    }

    public function envoyerMailFusionDoublon(string $destinataire, string $prenom, string $diplome, string $parcours): bool
    {
        $sujet = "Mise à jour de votre parcours Alumni IUT";
        $urlConnexion = UrlService::baseUrl() . UrlService::generateUrl("authentification", "connexion");

        $message = '
    <div style="font-family: Arial, sans-serif; color: #202733; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #3182CE; margin-bottom: 20px;">Diplôme ajouté à votre profil Alumni</h2>
        <p>Bonjour <strong>' . htmlspecialchars($prenom) . '</strong>,</p>
        <p>Suite à l\'examen de votre demande, le diplôme <strong>' . htmlspecialchars(strtoupper($diplome) . ' ' . $parcours) . '</strong> a été rattaché à votre fiche Alumni existante.</p>
        <p style="margin: 25px 0;">
            <a href="' . htmlspecialchars($urlConnexion) . '" target="_blank" style="background-color: #3182CE; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold;">Accéder à mon compte</a>
        </p>
    </div>';

        return $this->envoyer($destinataire, $sujet, $message);
    }

    public function envoyerMailInvitationAlumni(string $destinataire, string $prenom, string $motDePasseTemporaire): bool
    {
        $sujet = "Activation de votre compte Alumni IUT";
        $urlConnexion = UrlService::baseUrl() . UrlService::generateUrl("authentification", "connexion");

        $message = '
    <div style="font-family: Arial, sans-serif; color: #202733; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="color: #3182CE; margin-bottom: 20px;">Bienvenue sur le réseau Alumni IUT</h2>
        <p>Bonjour <strong>' . htmlspecialchars($prenom) . '</strong>,</p>
        <p>Votre candidature a été validée par le département. Votre compte Alumni a été créé avec les identifiants temporaires suivants :</p>
        <p style="background-color: #F3F4F6; padding: 15px; border-radius: 6px;">
            <strong>Identifiant :</strong> ' . htmlspecialchars($destinataire) . '<br>
            <strong>Mot de passe temporaire :</strong> <code>' . htmlspecialchars($motDePasseTemporaire) . '</code>
        </p>
        <p style="margin: 25px 0;">
            <a href="' . htmlspecialchars($urlConnexion) . '" target="_blank" style="background-color: #3182CE; color: #ffffff; padding: 12px 24px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold;">Se connecter au portail</a>
        </p>
    </div>';

        return $this->envoyer($destinataire, $sujet, $message);
    }
}