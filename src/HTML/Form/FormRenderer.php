<?php

declare(strict_types=1);

namespace WebApp\HTML\Form;

use WebApp\HTML\ExtraHTML;
use WebApp\HTML\UiHelper;
use WebApp\Modele\DataObject\Form\base\AbstractFormDto;

final class FormRenderer
{
    /**
     * @param array<string, mixed> $extraAttributes
     */
    public function renderField(
        ?AbstractFormDto $form,
        string $fieldName,
        ?FormOptions $options = null,
        array $extraAttributes = [],
    ): string {
        $field = $form?->getField($fieldName) ?? null;
        if ($field === null) {
            return '';
        }

        $errors = $field->getErrors();
        $hasError = $errors !== [];

        $labelHtml = $this->renderLabel($field);
        $controlHtml = match ($field->type) {
            InputType::Select => $this->renderSelect($field, $options, $hasError, $extraAttributes),
            InputType::CheckboxGroup => $this->renderCheckboxGroup($field, $options, $hasError, $extraAttributes),
            default => $this->renderInput($field, $hasError, $extraAttributes),
        };

        $errorsHtml = '';
        foreach ($errors as $error) {
            $errorsHtml .= sprintf(
                '<p class="help is-danger">%s</p>',
                $this->escape($error),
            );
        }

        return sprintf(
            '<div class="field">%s%s%s</div>',
            $labelHtml,
            $controlHtml,
            $errorsHtml,
        );
    }

    private function renderLabel(FormField $field): string
    {
        if ($field->type === InputType::CheckboxGroup) {
            return '';
        }

        return sprintf(
            '<label class="label" for="%s">%s</label>',
            $this->escape($field->name),
            $this->escape($field->label),
        );
    }

    /**
     * @param array<string, mixed> $extraAttributes
     */
    private function renderInput(FormField $field, bool $hasError, array $extraAttributes): string
    {
        $attributes = $this->collectConstraintAttributes($field);

        $attributes['type'] = $field->type->value;
        $attributes['id'] = $field->name;
        $attributes['name'] = $field->name;

        $classes = ['input'];
        if ($hasError) {
            $classes[] = 'is-danger';
        }
        if (isset($extraAttributes['class']) && is_string($extraAttributes['class'])) {
            $classes[] = $extraAttributes['class'];
            unset($extraAttributes['class']);
        }
        $attributes['class'] = implode(' ', $classes);

        if ($field->type !== InputType::Password && $field->type !== InputType::File) {
            $value = $field->getValue();
            if (is_scalar($value)) {
                $attributes['value'] = (string) $value;
            }
        }

        $merged = array_merge($attributes, $extraAttributes);
        $inputHtml = sprintf('<input%s>', $this->buildAttributesString($merged));

        return $this->wrapControl($inputHtml, $extraAttributes);
    }

    /**
     * @param array<string, mixed> $extraAttributes
     */
    private function renderSelect(
        FormField $field,
        ?FormOptions $options,
        bool $hasError,
        array $extraAttributes,
    ): string {
        $attributes = $this->collectConstraintAttributes($field);
        $attributes['name'] = $field->name;
        $attributes['id'] = $field->name;

        foreach ($extraAttributes as $attr => $val) {
            if (!str_starts_with($attr, '_') && $attr !== 'class' && $attr !== 'icon') {
                $attributes[$attr] = $val;
            }
        }

        $currentValue = $field->getValue();
        $currentString = is_scalar($currentValue) ? (string) $currentValue : '';

        $optionTags = [];
        $placeholder = $extraAttributes[ExtraHTML::_PlaceHolder->value] ?? null;
        if (is_string($placeholder) && $placeholder !== '') {
            $optionTags[] = sprintf(
                '<option value="">%s</option>',
                $this->escape($placeholder),
            );
        }

        $choices = $options?->get($field->name) ?? [];
        foreach ($choices as $val => $label) {
            $valStr = (string) $val;
            $selected = $currentString === $valStr ? ' selected' : '';
            $optionTags[] = sprintf(
                '<option value="%s"%s>%s</option>',
                $this->escape($valStr),
                $selected,
                $this->escape((string) $label),
            );
        }

        $selectClass = $hasError ? 'select is-fullwidth is-danger' : 'select is-fullwidth';
        $selectHtml = sprintf(
            '<div class="%s"><select%s>%s</select></div>',
            $selectClass,
            $this->buildAttributesString($attributes),
            implode('', $optionTags),
        );

        return $this->wrapControl($selectHtml, $extraAttributes);
    }

    /**
     * @param array<string, mixed> $extraAttributes
     */
    private function renderCheckboxGroup(
        FormField $field,
        ?FormOptions $options,
        bool $hasError,
        array $extraAttributes,
    ): string {
        $rawValue = $field->getValue();
        $selected = is_array($rawValue) ? array_map('strval', $rawValue) : [];
        $choices = $options?->get($field->name) ?? [];
        $baseAttributes = $this->collectConstraintAttributes($field);

        $labelClasses = ['checkbox'];
        $extraLabelClass = $extraAttributes['label_class'] ?? null;
        if (is_string($extraLabelClass) && $extraLabelClass !== '') {
            $labelClasses[] = $extraLabelClass;
        } else {
            $labelClasses[] = 'mr-4';
        }
        $labelClassAttr = implode(' ', $labelClasses);

        $checkboxClasses = [];
        $extraCheckboxClass = $extraAttributes['checkbox_class'] ?? null;
        if (is_string($extraCheckboxClass) && $extraCheckboxClass !== '') {
            $checkboxClasses[] = $extraCheckboxClass;
        }
        if (isset($baseAttributes['class']) && is_string($baseAttributes['class']) && $baseAttributes['class'] !== '') {
            $checkboxClasses[] = $baseAttributes['class'];
            unset($baseAttributes['class']);
        }

        $textClasses = [];
        $extraTextClass = $extraAttributes['text_class'] ?? null;
        if (is_string($extraTextClass) && $extraTextClass !== '') {
            $textClasses[] = $extraTextClass;
        }
        $textClassAttr = implode(' ', $textClasses);

        $itemsHtml = [];
        foreach ($choices as $val => $label) {
            $valStr = (string) $val;
            $inputId = $field->name . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $valStr);
            $isChecked = in_array($valStr, $selected, true);

            $inputAttrs = array_merge($baseAttributes, [
                'type' => 'checkbox',
                'id' => $inputId,
                'name' => $field->name . '[]',
                'value' => $valStr,
                'checked' => $isChecked,
            ]);

            if ($checkboxClasses !== []) {
                $inputAttrs['class'] = implode(' ', $checkboxClasses);
            }

            $itemsHtml[] = sprintf(
                '<label class="%s" for="%s"><input%s> <span class="%s">%s</span></label>',
                $this->escape($labelClassAttr),
                $this->escape($inputId),
                $this->buildAttributesString($inputAttrs),
                $this->escape($textClassAttr),
                $this->escape((string) $label),
            );
        }

        $groupClasses = ['checkbox-group'];
        if ($hasError) {
            $groupClasses[] = 'has-text-danger';
        }
        $controlClass = $extraAttributes['control_class'] ?? ($extraAttributes['class'] ?? null);
        if (is_string($controlClass) && $controlClass !== '') {
            $groupClasses[] = $controlClass;
        }

        $groupHtml = sprintf(
            '<div class="%s">%s</div>',
            $this->escape(implode(' ', $groupClasses)),
            implode('', $itemsHtml),
        );

        return sprintf(
            '<p class="label">%s</p>%s',
            $this->escape($field->label),
            $this->wrapControl($groupHtml, $extraAttributes),
        );
    }

    /**
     * @param array<string, mixed> $extraAttributes
     */
    private function wrapControl(string $innerHtml, array $extraAttributes): string
    {
        $icon = $extraAttributes[ExtraHTML::Icon->value] ?? null;
        if (!is_string($icon) || $icon === '') {
            return sprintf('<div class="control">%s</div>', $innerHtml);
        }

        return sprintf(
            '<div class="control has-icons-left">%s<span class="icon is-small is-left"><i class="%s"></i></span></div>',
            $innerHtml,
            $this->escape($icon),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function collectConstraintAttributes(FormField $field): array
    {
        return $field->getHtmlAttributes();
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function buildAttributesString(array $attributes): string
    {
        $parts = [];
        foreach ($attributes as $name => $value) {
            if (str_starts_with($name, '_') || $value === false || $value === null) {
                continue;
            }
            if ($value === true) {
                $parts[] = ' ' . $this->escape($name);
                continue;
            }
            if (is_scalar($value)) {
                $parts[] = sprintf(' %s="%s"', $this->escape($name), $this->escape((string) $value));
            }
        }

        return implode('', $parts);
    }

    private function escape(string $value): string
    {
        return UiHelper::e($value);
    }
}