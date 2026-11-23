<?php

namespace WebApp\HTML\DataObject\Builder\actions;

/**
 * @template-extends ActionMenuBuilder<SimpleActionMenuBuilder>
 */
class SimpleActionMenuBuilder extends ActionMenuBuilder
{

    /**
     * @return SimpleActionMenuBuilder
     */
    public function self(): ActionMenuBuilder
    {
        return $this;
    }

    /**
     * @return SimpleActionMenuBuilder
     */
    public static function create(): ActionMenuBuilder
    {
        return new self();
    }
}