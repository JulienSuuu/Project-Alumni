<?php

namespace WebApp\Modele\DataObject\ValueObject;

use WebApp\Services\UrlService;

readonly class ButtonReturn
{
    public function __construct(
        private string $controller,
        private string $action,
        public string $title = 'Retour',
        private array $params = []
    )
    {
    }


    function buildUrl() : string
    {
        return UrlService::generateUrl($this->controller, $this->action, $this->params);
    }
}