<?php

namespace WebApp\Lib;

use WebApp\Modele\DataObject\entity\CandidatureDTO;

class VerificationEmail
{

    public static function aValiderEmail(CandidatureDTO $candidature) : bool
    {
        return $candidature->isEstVerifie();
    }
    public static function createNonce() : string {
        $octetAleatoires = random_bytes(ceil(192 / 8));
        return substr(base64_encode($octetAleatoires), 0, 32);
    }

}