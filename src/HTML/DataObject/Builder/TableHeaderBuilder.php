<?php

namespace WebApp\HTML\DataObject\Builder;

use WebApp\HTML\DataObject\TableHeaderColumn;
use WebApp\HTML\DataObject\TableHeaderConfig;
use WebApp\Services\UrlService;

final class TableHeaderBuilder
{
    /** @var array<int, TableHeaderColumn> */
    private array $columns = [];
    private string $theadClass = 'table-header-custom';
    private string $trClass = '';

    private ?string $sortController = null;
    private ?string $sortAction = null;
    private string $currentSort = '';
    private string $currentOrder = 'ASC';

    /** @var array<string, mixed> */
    private array $baseParams = [];

    public static function create(): self
    {
        return new self();
    }

    /**
     * @param string[] $preserveKeys
     */
    public function withSortContext(
        string $controller,
        string $action,
        int $parPage,
        array $preserveKeys = ['recherche', 'role', 'statut']
    ): self {
        $this->sortController = $controller;
        $this->sortAction = $action;
        $this->currentSort = isset($_GET['tri']) && is_scalar($_GET['tri']) ? (string) $_GET['tri'] : '';
        $this->currentOrder = (isset($_GET['ordre']) && strtoupper((string) $_GET['ordre']) === 'DESC') ? 'DESC' : 'ASC';

        $params = [
            'page'    => 1,
            'parPage' => $parPage,
        ];

        foreach ($preserveKeys as $key) {
            if (!isset($_GET[$key])) {
                continue;
            }

            $raw = $_GET[$key];

            if (is_array($raw)) {
                $cleaned = $this->deleteEmptyValues($raw);
                if ($cleaned !== []) {
                    $params[$key] = $cleaned;
                }
                continue;
            }

            if (is_scalar($raw)) {
                $val = trim((string) $raw);
                if ($val !== '') {
                    $params[$key] = $val;
                }
            }
        }

        $this->baseParams = $params;
        return $this;
    }

    /**
     * @param array $values
     * @return array
     */
    private function deleteEmptyValues(array $values): array
    {
        $result = [];

        foreach ($values as $k => $v) {
            if (is_array($v)) {
                $nested = $this->deleteEmptyValues($v);
                if ($nested !== []) {
                    $result[$k] = $nested;
                }
                continue;
            }

            if ($v !== null && trim((string) $v) !== '') {
                $result[$k] = is_string($v) ? trim($v) : $v;
            }
        }

        return $result;
    }

    public function addSortableColumn(
        string $label,
        string $sortKey,
        string $alignClass = 'has-text-centered',
        string $extraClass = '',
        string $style = '',
    ): self {
        $sortUrl = null;
        if ($this->sortController !== null && $this->sortAction !== null) {
            $nextOrder = ($this->currentSort === $sortKey && $this->currentOrder === 'ASC') ? 'DESC' : 'ASC';
            $sortUrl = UrlService::generateUrl($this->sortController, $this->sortAction, array_merge($this->baseParams, [
                'tri'   => $sortKey,
                'ordre' => $nextOrder,
            ]));
        }

        if ($this->currentSort !== $sortKey) {
            $arrow = '▲▼';
        } else {
            $arrow = $this->currentOrder === 'ASC' ? '▲' : '▼';
        }

        return $this->addColumn(
            label: $label,
            sortUrl: $sortUrl,
            sortIconHtml: '<span class="sort-arrows">' . $arrow . '</span>',
            alignClass: $alignClass,
            extraClass: $extraClass,
            style: $style,
        );
    }

    public function withTheadClass(string $theadClass): self
    {
        $this->theadClass = $theadClass;
        return $this;
    }

    public function withTrClass(string $trClass): self
    {
        $this->trClass = $trClass;
        return $this;
    }

    public function addColumn(
        string $label,
        ?string $sortUrl = null,
        string $sortIconHtml = '',
        string $alignClass = 'has-text-centered',
        string $extraClass = '',
        string $style = '',
    ): self {
        $this->columns[] = new TableHeaderColumn(
            label: $label,
            sortUrl: $sortUrl,
            sortIconHtml: $sortIconHtml,
            alignClass: $alignClass,
            extraClass: $extraClass,
            style: $style,
        );

        return $this;
    }

    public function addSpacer(string $style = 'width: 40px;', string $extraClass = ''): self
    {
        return $this->addColumn(
            label: '',
            alignClass: '',
            extraClass: $extraClass,
            style: $style,
        );
    }

    public function build(): TableHeaderConfig
    {
        return new TableHeaderConfig(
            columns: $this->columns,
            theadClass: $this->theadClass,
            trClass: $this->trClass,
        );
    }
}