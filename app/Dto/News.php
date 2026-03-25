<?php

declare(strict_types=1);

namespace App\Dto;

use JsonSerializable;

final class News implements JsonSerializable
{
    public function __construct(
        public readonly string $date,
        public readonly string $title,
        public readonly string $url,
        public readonly ?string $image = null,
    ) {}

    public function jsonSerialize(): array
    {
        return [
            'date'  => $this->date,
            'title' => $this->title,
            'url'   => $this->url,
            'image' => $this->image,
        ];
    }
}
