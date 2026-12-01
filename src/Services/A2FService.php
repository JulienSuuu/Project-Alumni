<?php

namespace WebApp\Services;

use Exception;
use WebApp\Attributes\component\Service;
use WebApp\Attributes\Inject;
use WebApp\Exceptions\CodeExpireException;
use WebApp\Exceptions\CodeInvalideException;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\InputException;
use WebApp\Exceptions\SessionExpireeException;
use WebApp\Lib\Session;
use WebApp\Lib\UuidGenerator;
use WebApp\Modele\DataObject\entity\A2FDto;
use WebApp\Modele\Repository\A2FRepository;
use WebApp\Services\base\MailerServiceInterface;

#[Service]
class A2FService
{

    private A2FRepository $repository;


    public function __construct
    (
        A2FRepository $repository,
        #[Inject(MailerService::class)] private readonly MailerServiceInterface $mailer
    )
    {
        $this->repository = $repository;
    }

    /**
     * @throws Exception
     */
    function valider(string $utilisateurId): string
    {
        $appareil = UuidGenerator::guidv4();

        $a2f = new A2FDto(
            UuidGenerator::guidv4(),
            $utilisateurId,
            $appareil,
            expiresAt: date('Y-m-d H:i:s', strtotime('+7 days'))
        );

        $this->repository->save($a2f);

        return $appareil;
    }

    /**
     * @throws Exception
     */
    function verifierValidite(string $utilisateurId, ?string $appareil) : bool{
        if (!$appareil) {
            return false;
        }

        try {
            $a2f = $this->repository->findByUserIdAndDevice($utilisateurId, $appareil);
            return $a2f->expireAt > date('Y-m-d H:i:s');
        }catch (Exception $e){
            return false;
        }
    }

    /**
     * @param array{code?: string, expireAt?: string}|null $a2fSession
     * @throws InputException|DataNotFoundException|CodeExpireException|CodeInvalideException|Exception
     */
    public function verifierA2F(string $codeSaisi, string $utilisateurId, ?array $a2fSession): string
    {
        $codeSaisi = trim($codeSaisi);
        if ($codeSaisi === '') {
            throw new InputException("Veuillez renseigner le code de validation reçu par mail.");
        }

        $utilisateur = Session::getInstance()->get("utilisateur_a2f");

        $id = $utilisateur['id'];

        $codeAttendu = $a2fSession['code'] ?? null;
        $expiration = isset($a2fSession['expireAt']) ? (strtotime($a2fSession['expireAt']) ?: 0) : 0;

        if (!$codeAttendu || time() > $expiration) {
            throw new CodeExpireException("Le code a expiré.");
        }

        if ($codeSaisi !== $codeAttendu) {
            throw new CodeInvalideException("Code de validation incorrect.");
        }

        Session::getInstance()->unset("a2f");

        return $this->valider($utilisateurId);
    }


    /**
     * @throws Exception
     */
    public function envoyerCodeA2F(string $mail): array {

        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expireAt = date('Y-m-d H:i:s', time() + 120);
        $this->mailer->envoyerMailA2F($mail, $code, $expireAt);

        return [
            'code' => $code,
            'expireAt' => $expireAt,
        ];
    }
}