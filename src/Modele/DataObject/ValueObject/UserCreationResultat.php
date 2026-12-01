<?php

namespace WebApp\Modele\DataObject\ValueObject;
use WebApp\Modele\DataObject\Form\UserCreation\UserCreateDtoForm;

readonly class UserCreationResultat
{
    /**
     * @param array<string, mixed> $errors
     */
    private function __construct(
        public bool $success,
        public ?UserCreateDtoForm $dto,
        public ?string $message,
        public array $errors = [],
        public bool $clearEmail = false,
    ) {}

    public static function success(UserCreateDtoForm $dto, string $message): self
    {
        return new self(true, $dto, $message, [], false);
    }

    /**
     * @param array<string, mixed> $errors
     */
    public static function failure(
        ?UserCreateDtoForm $dto,
        string $message,
        array $errors = [],
        bool $clearEmail = false
    ): self {
        return new self(false, $dto, $message, $errors, $clearEmail);
    }
}