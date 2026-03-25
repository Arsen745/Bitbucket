<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Dto\News;

interface NewsParserInterface
{
    /**
     * @return News[]
     */
    public function parse(string $date): array;
}
