<?php

namespace WebApp\HTML;

use WebApp\Lib\ConfigParser;

class UiHelper
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function icon(string $faClass, string $extraClasses = '', string $title = ''): string
    {
        $classes = trim("icon {$extraClasses}");
        $titleAttr = $title !== ''
            ? sprintf(' title="%s"', self::e($title))
            : '';

        return sprintf(
            '<span class="%s"%s><i class="%s"></i></span>',
            self::e($classes),
            $titleAttr,
            self::e($faClass)
        );
    }

    public static function parcoursRow(
        string $diplomeLabel,
        string $parcoursLabel,
        string $departementLabel,
        ?string $anneeObtention = null,
        string $yearIcon = 'fas fa-calendar-alt'
    ): string {
        $yearHtml = ($anneeObtention !== null && $anneeObtention !== '')
            ? sprintf(
                '<div class="is-size-7 has-text-grey" style="white-space: nowrap;">%s %s</div>',
                self::icon($yearIcon, 'is-small mr-1'),
                self::e($anneeObtention)
            )
            : '';

        return sprintf(
            '<div class="is-flex is-justify-content-space-between is-align-items-center py-2 px-2" style="border-bottom: 1px solid #f3f4f6; gap: 1rem;">
                <div>
                    <span class="has-text-weight-semibold" style="color: #111827;">%s</span>
                    <span class="is-size-7 has-text-grey has-text-weight-semibold ml-2">%s</span>
                    <span class="is-size-7 has-text-grey ml-2">%s</span>
                </div>
                %s
            </div>',
            self::e($diplomeLabel),
            self::e($parcoursLabel),
            self::e($departementLabel),
            $yearHtml
        );
    }

    public static function scrollableList(
        string $itemsHtml,
        string $emptyMessage = 'Aucun élément renseigné.',
        int $maxHeight = 180
    ): string {
        $body = $itemsHtml !== ''
            ? $itemsHtml
            : sprintf('<p class="has-text-grey is-size-7 py-2 px-2 mb-0">%s</p>', self::e($emptyMessage));

        return sprintf(
            '<div style="max-height: %dpx; overflow-y: auto; border: 1px solid #e5e7eb; border-radius: 10px; padding: 0.25rem 0.5rem;">%s</div>',
            $maxHeight,
            $body
        );
    }

    public static function tag(
        string $label,
        string $figure = "is_rounded",
        string $color = 'is-info',
        bool $light = true,
        ?string $icon = null,
        string $extraClasses = ''
    ): string {
        $classes = trim(sprintf('tag %s %s %s %s', $figure ,$color, $light ? 'is-light' : '', $extraClasses));
        $iconHtml = $icon ? self::icon($icon, 'is-small mr-1') : '';

        return sprintf('<span class="%s">%s%s</span>', self::e($classes), $iconHtml, self::e($label));
    }

    public static function avatar(?string $photoUrl, string $initiales, int $size = 96, float $font_size = 2): string
    {
        $hasPhoto = !empty($photoUrl) && $photoUrl !== $initiales;
        $fontSizeCss = rtrim(rtrim(number_format($font_size, 2, '.', ''), '0'), '.') . 'rem';

        if ($hasPhoto) {
            $resolvedSrc = self::resolveAssetUrl($photoUrl);

            return sprintf(
                '<figure class="image mx-auto mb-0" style="width: %1$dpx; height: %1$dpx;">
                <img class="is-rounded" src="%2$s" alt="Photo de profil"
                     style="width: %1$dpx; height: %1$dpx; object-fit: cover; border: 3px solid #f3f4f6; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
            </figure>',
                $size,
                self::e($resolvedSrc)
            );
        }

        return sprintf(
            '<figure class="image mx-auto mb-0" style="width: %1$dpx; height: %1$dpx;">
            <span class="has-background-primary has-text-white is-flex is-justify-content-center is-align-items-center"
                  style="width: %1$dpx; height: %1$dpx; border-radius: 50%%; font-size: %3$s; font-weight: bold; border: 3px solid #f3f4f6; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin: 0 auto;">
                %2$s
            </span>
        </figure>',
            $size,
            self::e($initiales),
            $fontSizeCss
        );
    }

    private static function resolveAssetUrl(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $baseUrl = ConfigParser::getInstance()?->getBaseUrl();
        $cleanPath = ltrim($path, '/');

        if (!empty($baseUrl)) {
            return rtrim($baseUrl, '/') . '/' . $cleanPath;
        }

        return '/' . $cleanPath;
    }

    public static function box(string $title, string $faIcon, string $iconColor, string $contentHtml, string $extraClasses = ''): string
    {
        return sprintf(
            '<div class="card shadow-sm mb-3 %s" style="border-radius: 12px; border: 1px solid #e5e7eb; overflow: hidden;">
                <div class="card-content p-4">
                    <h2 class="title is-6 mb-3 is-flex is-align-items-center" style="color: #374151; font-weight: 600;">
                        %s
                        <span>%s</span>
                    </h2>
                    %s
                </div>
            </div>',
            self::e($extraClasses),
            self::icon($faIcon, "mr-2 {$iconColor}"),
            self::e($title),
            $contentHtml
        );
    }

    /**
     * Champ d'information standard (Label + Valeur ou fallback gris).
     */
    public static function field(
        string $label,
        ?string $value,
        string $columnClass = 'is-half',
        string $emptyText = 'Non renseigné',
        string $valueClass = ''
    ): string {
        $content = ($value !== null && $value !== '')
            ? sprintf('<span class="%s">%s</span>', self::e($valueClass), self::e($value))
            : sprintf('<span class="has-text-grey-light">%s</span>', self::e($emptyText));

        return sprintf(
            '<div class="column %s">
                <p class="heading has-text-grey">%s</p>
                <p class="is-size-6">%s</p>
            </div>',
            self::e($columnClass),
            self::e($label),
            $content
        );
    }


    /**
     * Champ contenant un bouton lien externe sécurisé (ex: LinkedIn).
     */
    public static function linkField(
        string $label,
        ?string $url,
        string $buttonText,
        string $faIcon = 'fas fa-external-link-alt',
        string $columnClass = 'is-half',
        string $emptyText = 'Non renseigné'
    ): string {
        if (!empty($url) && filter_var($url, FILTER_VALIDATE_URL)) {
            $content = sprintf(
                '<a href="%s" target="_blank" rel="noopener noreferrer" class="button is-small is-link is-light">
                    %s
                    <span>%s</span>
                </a>',
                self::e($url),
                self::icon($faIcon),
                self::e($buttonText)
            );
        } else {
            $content = sprintf('<span class="has-text-grey-light">%s</span>', self::e($emptyText));
        }

        return sprintf(
            '<div class="column %s">
                <p class="heading has-text-grey">%s</p>
                <p class="is-size-6">%s</p>
            </div>',
            self::e($columnClass),
            self::e($label),
            $content
        );
    }

    /**
     * Élément booléen (coche verte ou croix grise).
     */
    public static function booleanItem(string $label, bool $active, string $columnClass = 'is-half'): string
    {
        $tagColor = $active ? 'is-success is-light' : 'is-light has-text-grey';
        $faIcon = $active ? 'fas fa-check' : 'fas fa-times';
        $textClass = $active ? 'has-text-weight-medium' : 'has-text-grey';

        return sprintf(
            '<div class="column %s">
                <div class="is-flex is-align-items-center">
                    <span class="tag %s mr-2"><i class="%s"></i></span>
                    <span class="%s">%s</span>
                </div>
            </div>',
            self::e($columnClass),
            $tagColor,
            $faIcon,
            $textClass,
            self::e($label)
        );
    }

    /**
     * Bouton lien Bulma.
     */
    public static function buttonLink(
        string $label,
        string $url,
        string $color = 'is-light',
        ?string $faIcon = null,
        string $extraClasses = ''
    ): string {
        $iconHtml = $faIcon ? self::icon($faIcon) : '';
        $classes = trim("button {$color} {$extraClasses}");

        return sprintf(
            '<p class="control">
            <a href="%s" class="%s">%s<span>%s</span></a>
        </p>',
            self::e($url),
            self::e($classes),
            $iconHtml,
            self::e($label)
        );
    }

    public static function notification(string $message, string $color = 'is-info', string $faIcon = 'fas fa-info-circle'): string
    {
        return sprintf(
            '<div class="notification %s is-light py-3 px-4 mb-4">
                <div class="is-flex is-align-items-center">
                    %s
                    <div>%s</div>
                </div>
            </div>',
            self::e($color),
            self::icon($faIcon, 'mr-3 is-size-5'),
            $message
        );
    }

    public static function contactLine(
        string $faIcon,
        string $label,
        ?string $value,
        string $extraClasses = '',
        ?string $emptyText = null
    ): string {
        $isEmpty = $value === null || trim($value) === '';
        if ($isEmpty && ($emptyText === null || trim($emptyText) === '')) {
            return '';
        }

        $classes = trim("is-size-7 has-text-grey mb-2 is-flex is-align-items-center {$extraClasses}");
        $titleAttr = $label !== '' ? sprintf(' title="%s"', self::e($label)) : '';
        $content = !$isEmpty
            ? self::e($value)
            : '<span class="fst-italic">' . self::e($emptyText) . '</span>';

        return sprintf(
            '<p class="%s"%s>
            %s
            <span>%s</span>
        </p>',
            self::e($classes),
            $titleAttr,
            self::icon($faIcon, 'mr-2 has-text-primary is-small', $label),
            $content
        );
    }

    public static function formInput(
        string $name,
        string $label,
        string $type = 'text',
        ?string $value = null,
        ?string $error = null,
        ?string $placeholder = null,
        ?string $pattern = null,
        ?string $title = null,
        ?string $faIcon = null,
        bool $required = true,
        ?int $maxLength = 255
    ): string {
        $id = self::e($name);
        $hasError = $error !== null && $error !== '';
        $inputClass = 'input' . ($hasError ? ' is-danger' : '');
        $controlClass = 'control' . ($faIcon ? ' has-icons-left' : '');

        $iconHtml = $faIcon
            ? sprintf('<span class="icon is-small is-left"><i class="%s"></i></span>', self::e($faIcon))
            : '';

        $attrs = [
            sprintf('class="%s"', self::e($inputClass)),
            sprintf('type="%s"', self::e($type)),
            sprintf('id="%s"', $id),
            sprintf('name="%s"', self::e($name)),
            $placeholder !== null ? sprintf('placeholder="%s"', self::e($placeholder)) : '',
            $pattern !== null ? sprintf('pattern="%s"', self::e($pattern)) : '',
            $title !== null ? sprintf('title="%s"', self::e($title)) : '',
            $maxLength !== null ? sprintf('maxlength="%d"', $maxLength) : '',
            sprintf('value="%s"', self::e($value)),
            $required ? 'required' : '',
        ];

        $attrString = implode(' ', array_filter($attrs));
        $errorHtml = $hasError
            ? sprintf('<p class="help is-danger">%s</p>', self::e($error))
            : '';

        return sprintf(
            '<div class="field">
                <label class="label" for="%1$s" style="color: #374151;">%2$s</label>
                <div class="%3$s">
                    <input %4$s>
                    %5$s
                </div>
                %6$s
            </div>',
            $id,
            self::e($label),
            self::e($controlClass),
            $attrString,
            $iconHtml,
            $errorHtml
        );
    }

    public static function avatarUploadForm(
        string $actionUrl,
        int|string $targetId,
        string $fieldName = 'photo',
        string $inputId = 'photoProfilInput',
        string $faIcon = 'fas fa-camera',
        string $title = 'Modifier la photo de profil',
        string $accept = 'image/png, image/jpeg, image/webp'
    ): string {
        return sprintf(
            '<form action="%1$s" method="POST" enctype="multipart/form-data" style="margin: 0;">
                <input type="hidden" name="id" value="%2$s">
                <input type="file"
                       id="%3$s"
                       name="%4$s"
                       accept="%5$s"
                       class="is-hidden"
                       onchange="this.form.submit()">
                <label for="%3$s"
                       title="%6$s"
                       aria-label="%6$s"
                       class="button is-small is-rounded is-white"
                       style="position: absolute; bottom: 8px; right: 0; width: 30px; height: 30px; padding: 0; border: 1px solid #e5e7eb; box-shadow: 0 2px 6px rgba(0,0,0,0.12); color: #374151; cursor: pointer;">
                    %7$s
                </label>
            </form>',
            self::e($actionUrl),
            self::e((string) $targetId),
            self::e($inputId),
            self::e($fieldName),
            self::e($accept),
            self::e($title),
            self::icon($faIcon, 'is-small fa-xs')
        );
    }

    public static function emptyRow(int $colspan, string $message = 'Aucun élément ne correspond à vos critères.'): string
    {
        $cols = max(1, $colspan);
        $safeMessage = UiHelper::e($message);

        return <<<HTML
        <tr>
            <td colspan="{$cols}" class="has-text-centered py-6 text-secondary-custom">
                {$safeMessage}
            </td>
        </tr>
        HTML;
    }
}