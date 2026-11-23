<?php

namespace WebApp\Modele\Repository\builder;

final readonly class Pagination
{
    public int $page;
    public int $perPage;
    public int $offset;

    public function __construct(int $page = 1, int $perPage = 10)
    {
        $this->page = max(1, $page);
        $this->perPage = max(1, $perPage);
        $this->offset = ($this->page - 1) * $this->perPage;
    }


}