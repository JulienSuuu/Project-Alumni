<?php

namespace WebApp\Lib;

use WebApp\Modele\DataObject\entity\CandidatureDTO;
use WebApp\Modele\DataObject\entity\utilisateur\Utilisateur;
use WebApp\Services\UrlService;

class VerificationEmail
{
    public static function sendVerificationEmail(CandidatureDTO $candidature) : void {
        $destinataire = htmlspecialchars($candidature->email);
        $nonce=$candidature->getNonce();
        $sujet = "Confirmation de votre email";
        $enTete="Content-type:text/html;charset=UTF-8\r\n";
        $url=UrlService::generateUrl("candidature", "suivie", ["token" => $nonce]);
        $corpEmail = "<a href=\"$url\">Validation de votre email</a>";
        mail($destinataire, $sujet, $corpEmail, $enTete);
    }

    public static function traiterEmailValidation(string $id, string $nonce) : bool{
        return true;
    }

    public static function aValiderEmail(CandidatureDTO $candidature) : bool
    {
        return $candidature->isEstVerifie();
    }
    public static function createNonce() : string {
        $octetAleatoires = random_bytes(ceil(192 / 8));
        return substr(base64_encode($octetAleatoires), 0, 32);
    }

}