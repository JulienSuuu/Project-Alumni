<?php

namespace WebApp\Services;

class MailService
{

    private function envoyer(string $destinataire, string $sujet, string $message) : bool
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
}