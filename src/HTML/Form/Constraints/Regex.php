<?php

declare(strict_types=1);

namespace WebApp\HTML\Form\Constraints;

use WebApp\HTML\Form\ConstraintType;

final class Regex implements FormConstraint
{
    public function __construct(
        private readonly string $pattern,
        private readonly string $message = 'Format invalide.',
        private readonly ?string $htmlPattern = null,
    ) {}

    public function isValid(mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (!is_scalar($value) || is_bool($value)) {
            return false;
        }

        return preg_match($this->pattern, (string) $value) === 1;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * @return array<string, string|int|bool>
     */
    public function getHtmlAttributes(): array
    {
        $pattern = $this->htmlPattern ?? $this->normalizeForHtml($this->pattern);

        if ($pattern === '') {
            return [];
        }

        return [
            ConstraintType::PATTERN->value => $pattern,
        ];
    }

    private function normalizeForHtml(string $pcrePattern): string
    {
        if (strlen($pcrePattern) < 3) {
            return $pcrePattern;
        }

        $delimiter = $pcrePattern[0];
        $lastPos = strrpos($pcrePattern, $delimiter, 1);

        if ($lastPos === false) {
            return $pcrePattern;
        }

        $body = substr($pcrePattern, 1, $lastPos - 1);
        $body = ltrim($body, '^');
        return rtrim($body, '$');
    }
}