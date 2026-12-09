<?php

namespace WebApp\Services;

use WebApp\Attributes\component\Service;
use WebApp\Exceptions\DataNotFoundException;
use WebApp\Exceptions\ValidationException;
use WebApp\Factory\UserCreateFactoryDto;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;
use WebApp\Modele\DataObject\ValueObject\UserCreationResultat;
use WebApp\Services\utilisateur\UtilisateurService;
use WebApp\Validator\Hydrator\FormHydrator;

#[Service]
class UserCreationService
{
    public function __construct(
        private readonly UserCreateFactoryDto $userFormFactory,
        private readonly FormHydrator $hydrator,
        private readonly UtilisateurService $utilisateurService,
    ) {}

    /**
     * @param array<string, mixed> $postData
     */
    public function createAndSaveFromRequest(array $postData): UserCreationResultat
    {
        try {
            $dto = $this->userFormFactory->createFromRequest($postData);
        } catch (\InvalidArgumentException $e) {
            $dto = $this->hydrator->hydrate(UserCreateDtoForm::class, $postData);

            return UserCreationResultat::failure(
                dto: $dto,
                message: $e->getMessage()
            );
        }

        try {
            $this->utilisateurService->createAndSave($dto);

            return UserCreationResultat::success(
                dto: $dto,
                message: "l'utilisateur " . $dto->nom . " a été créé avec succés !"
            );
        } catch (ValidationException|DataNotFoundException $e) {
            return UserCreationResultat::failure(
                dto: $dto,
                message: $e->getMessage(),
                errors: $e->errors ?? []
            );
        } catch (\Throwable $e) {
            return UserCreationResultat::failure(
                dto: $dto,
                message: "Un utilisateur avec l'addresse mail suivante : $dto->email, existe déjà",
                clearEmail: true
            );
        }
    }
}