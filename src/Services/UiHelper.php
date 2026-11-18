<?php

namespace WebApp\Services;

class UiHelper
{
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function icon(string $faClass, string $extraClasses = ''): string
    {
        $classes = trim("icon {$extraClasses}");
        return sprintf(
            '<span class="%s"><i class="%s"></i></span>',
            self::e($classes),
            self::e($faClass)
        );
    }

    public static function tag(
        string $label,
        string $color = 'is-info',
        bool $light = true,
        ?string $icon = null,
        string $extraClasses = ''
    ): string {
        $classes = trim(sprintf('tag is-rounded %s %s %s', $color, $light ? 'is-light' : '', $extraClasses));
        $iconHtml = $icon ? self::icon($icon, 'is-small mr-1') : '';

        return sprintf('<span class="%s">%s%s</span>', self::e($classes), $iconHtml, self::e($label));
    }

    public static function avatar(?string $photoUrl, string $initiales, int $size = 96): string
    {
        $hasPhoto = !empty($photoUrl) && $photoUrl !== $initiales;

        if ($hasPhoto) {
            return sprintf(
                '<figure class="image is-%1$dx%1$d mx-auto mb-3">
                    <img class="is-rounded" src="%2$s" alt="Photo de profil"
                         style="width: %1$dpx; height: %1$dpx; object-fit: cover; border: 3px solid #f3f4f6; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                </figure>',
                $size,
                self::e($photoUrl)
            );
        }

        return sprintf(
            '<figure class="image is-%1$dx%1$d mx-auto mb-3">
                <span class="has-background-primary has-text-white is-flex is-justify-content-center is-align-items-center"
                      style="width: %1$dpx; height: %1$dpx; border-radius: 50%%; font-size: 2rem; font-weight: bold; border: 3px solid #f3f4f6; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); margin: 0 auto;">
                    %2$s
                </span>
            </figure>',
            $size,
            self::e($initiales)
        );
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
        ?string $faIcon = null
    ): string {
        $iconHtml = $faIcon ? self::icon($faIcon) : '';
        return sprintf(
            '<p class="control">
                <a href="%s" class="button %s">%s<span>%s</span></a>
            </p>',
            self::e($url),
            self::e($color),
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

    public static function contactLine(string $faIcon, string $label, ?string $value): string
    {
        if (empty($value)) {
            return '';
        }
        return sprintf(
            '<p class="is-size-7 has-text-grey mb-2 is-flex is-align-items-center">
                %s
                <span>%s</span>
            </p>',
            self::icon($faIcon, 'mr-2 has-text-primary is-small'),
            self::e($value)
        );
    }

    public static function input(
        string $type,
        string $id,
        string $nom,
        string $placeholder,
        string $title,
        bool $error = false,
        ?string $pattern = null,
        ?string $value = null,
        bool $isRequired = true,

    ): string
    {

        return sprintf(
            '<input class="input %b" type="%s" id="%s"
                   name="%s" placeholder="%s" maxlength="50"
                   pattern="%s"
                   title="%s"
                   value="%s"
                   %s>',
            $error ? "is-danger" : "",
            $type,
            $id,
            $nom,
            $placeholder,
            $pattern,
            $title,
            self::e($value),
            ($isRequired ? "required" : "")
        );
    }

}