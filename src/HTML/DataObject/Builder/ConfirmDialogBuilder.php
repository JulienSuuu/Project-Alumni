<?php

namespace WebApp\HTML\DataObject\Builder;

use WebApp\HTML\DataObject\ConfirmDialogConfig;

final class ConfirmDialogBuilder
{
    private string $title = 'Confirmer l\'action';
    private string $message = 'Êtes-vous sûr de vouloir continuer ?';
    private string $subject = '';
    private string $actionUrl = '';
    /** @var array<string, string> */
    private array $hiddenInputs = [];
    private ?string $warningMessage = null;
    private string $confirmLabel = 'Confirmer';
    private string $cancelLabel = 'Annuler';
    private string $confirmButtonClass = 'btn-danger-custom';

    private function __construct(
        private readonly string $id,
    )
    {
    }

    public static function create(string $id): self
    {
        return new self($id);
    }

    public function withTitle(string $title): self
    {
        $this->title = $title;
        return $this;
    }

    public function withContent(string $message, string $subject): self
    {
        $this->message = $message;
        $this->subject = $subject;
        return $this;
    }

    public function withWarning(string $warningMessage): self
    {
        $this->warningMessage = $warningMessage;
        return $this;
    }

    public function withPostAction(string $actionUrl, array $hiddenInputs = []): self
    {
        $this->actionUrl = $actionUrl;
        $this->hiddenInputs = $hiddenInputs;
        return $this;
    }

    public function withButtons(
        string $confirmLabel,
        string $cancelLabel = 'Annuler',
        string $confirmButtonClass = 'btn-danger-custom'
    ): self
    {
        $this->confirmLabel = $confirmLabel;
        $this->cancelLabel = $cancelLabel;
        $this->confirmButtonClass = $confirmButtonClass;
        return $this;
    }

    public function build(): ConfirmDialogConfig
    {
        return new ConfirmDialogConfig(
            id: $this->id,
            title: $this->title,
            message: $this->message,
            subject: $this->subject,
            actionUrl: $this->actionUrl,
            hiddenInputs: $this->hiddenInputs,
            warningMessage: $this->warningMessage,
            confirmLabel: $this->confirmLabel,
            cancelLabel: $this->cancelLabel,
            confirmButtonClass: $this->confirmButtonClass,
        );
    }
}