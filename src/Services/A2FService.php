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
    function valider(string $utilisateurId): void
    {
        $appareil = UuidGenerator::guidv4();

        setcookie('a2f_device_token', $appareil, [
            'expires' => time() + (7 * 24 * 60 * 60),
            'path' => '/',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Strict'
        ]);

        $a2f = new A2FDto(
            UuidGenerator::guidv4(),
            $utilisateurId,
            $appareil,
            expiresAt: date('Y-m-d H:i:s', strtotime('+7 days'))
        );

        $this->repository->save($a2f);
    }

    /**
     * @throws Exception
     */
    function verifierValidite(string $utilisateurId) : bool{
        $appareil = $_COOKIE['a2f_device_token'] ?? null;

        if (!$appareil) {
            return false;
        }

        try {
            $a2f = $this->repository->findByUserIdAndDevice($utilisateurId, $appareil);
            $expireAt = $a2f->expireAt;
            if($expireAt > date('Y-m-d H:i:s')){
                return true;
            }

            return false;
        }catch (Exception $e){
            return false;
        }
    }

    /**
     * @throws InputException|DataNotFoundException|CodeExpireException|CodeInvalideException|Exception
     */
    public function verifierA2F(): void
    {
        $codeSaisi = trim($_POST['code'] ?? '');
        if (empty($codeSaisi)) {
            throw new InputException("Veuillez renseigner le code de validation reçu par mail.");
        }

        $utilisateur = Session::getInstance()->get("utilisateur_a2f");

        $id = $utilisateur['id'];

        $a2f = Session::getInstance()->getOrNull("a2f") ?? null;
        $codeAttendu = $a2f['code'] ?? null;
        $expiration = strtotime($a2f['expireAt']) ?? 0;

        if (!$codeAttendu || time() > $expiration) {
            throw new CodeExpireException("Le code a expiré.");
        }

        if ($codeSaisi !== $codeAttendu) {
            throw new CodeInvalideException("Code de validation incorrect.");
        }

        Session::getInstance()->unset("a2f");

        $this->valider($id);
    }


    /**
     * @throws Exception
     */
    public function envoyerCodeA2F(): void {
        $utilisateur = Session::getInstance()->get("utilisateur_a2f");
        if (!$utilisateur) {
            throw new SessionExpireeException("Session expirée. Veuillez vous reconnecter.");
        }

        $mail = $utilisateur['mail'] ?? null;

        $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expireAt = date('Y-m-d H:i:s', time() + 120);


        Session::getInstance()->set("a2f", [
            'code' => $code,
            'expireAt' => $expireAt
        ]);

        $this->mailer->envoyerMailA2F($mail, $code, $expireAt);
    }
}