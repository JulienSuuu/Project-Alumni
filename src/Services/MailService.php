<?php

namespace WebApp\Services;

use WebApp\Modele\Repository\A2FRepository;

class MailService
{

     private static function envoyer(string $destinataire, string $sujet, string $message) : bool
    {
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: no-reply@reseau-alumni.fr" . "\r\n";

        return mail($destinataire, $sujet, $message, $headers);
    }

    public static function envoyerMailActivation(string $destinataire, string $token) : bool {



        return false;
    }

    public static function envoyerMailSuivieConfirmation(string $destinataire, string $token) : bool {


        return false;
    }


    public static function envoyerMailA2F(string $destinataire, int $utilisateurId, $code, $expireAt): bool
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

        return self::envoyer($destinataire, $sujet, $message);
    }
}