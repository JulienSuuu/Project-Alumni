<?php
namespace WebApp\HTML\DataObject\Builder\actions;

use WebApp\HTML\DataObject\ActionItemConfig;
use WebApp\HTML\DataObject\ActionMenuConfig;
use WebApp\Modele\DataObject\entity\utilisateur\extension\UtilisateurData;
use WebApp\Services\UrlService;

/**
 * @template B of ActionMenuBuilder
 */
abstract class ActionMenuBuilder
{
    /** @var ActionItemConfig[] */
    private array $items = [];

    /**
     * @param string $label
     * @param string $icon
     * @param string $url
     * @param string $extraClasses
     * @return B
     */
    public function addLink(string $label, string $icon, string $url, bool $askedToBeArchived, string $extraClasses = 'is-light'): self
    {
        $this->items[] = new ActionItemConfig(
            label: $label,
            icon: $icon,
            extraClasses: $extraClasses,
            askedToBeArchive: $askedToBeArchived,
            url: $url,
            modalId: null
        );
        return $this->self();
    }

    /**
     * @param string $label
     * @param string $icon
     * @param string $modalId
     * @param string $extraClasses
     * @return B
     */
    public function addModalTrigger(string $label, string $icon, string $modalId, string $extraClasses = 'is-danger is-light'): self
    {
        $this->items[] = new ActionItemConfig(
            label: $label,
            icon: $icon,
            extraClasses: $extraClasses,
            askedToBeArchive: false,
            url: null,
            modalId: $modalId
        );
        return $this->self();
    }

    /**
     * @return B
     */
    abstract function self() : ActionMenuBuilder;

    /**
     * @return B
     */
    abstract static function create() : ActionMenuBuilder;


    public function build(): ActionMenuConfig
    {
        return new ActionMenuConfig($this->items);
    }
}