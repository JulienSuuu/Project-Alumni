<?php

namespace WebApp\HTML\DataObject\Builder;

use WebApp\Modele\Repository\config\CriteriaConfigInterface;

class CriteriaConfigBarBuilder extends CriteriaBarBuilder
{
    private CriteriaConfigInterface $config;



    public static function create(string $formSelector = 'form', ?CriteriaConfigInterface $config = null): static
    {
        $instance = parent::create($formSelector, $config);
        $instance->config = $config;
        return $instance;
    }

    public function addFieldFromConfig(string $key, string $label, string $typeField = "text", array $constraints = [] ) : static {
        return $this->addField($key, $label, $this->config?->getAllowedOperatorsFor($key), $typeField, $constraints);
    }

    public function addDateFieldFromConfig(string $key, string $label, string $typeField = "date", array $constraints = [] ) : static {
        return $this->addDateField($key, $label, $this->config?->getAllowedOperatorsFor($key), $typeField, $constraints);
    }



}