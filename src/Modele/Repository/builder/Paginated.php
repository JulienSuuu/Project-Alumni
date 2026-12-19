<?php

namespace WebApp\Modele\Repository\builder;

readonly class Paginated
{
    public function __construct(private Pagination $pagination)
    {
    }

    public function page() : int
    {
        return $this->pagination->page;
    }

    public function perPage() : int {
        return $this->pagination->perPage;
    }

    public function offset() : int {
        return $this->pagination->offset;
    }
}