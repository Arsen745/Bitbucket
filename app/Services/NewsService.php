<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\NewsParserInterface;
use App\Dto\News;
use Illuminate\Support\Facades\Cache;

final class NewsService
{
    public function __construct(
        private readonly NewsParserInterface $parser,
    ) {}

    /**
     * @return News[]
     */
    public function getNews(string $date, ?string $search = null): array
    {
        $cacheKey = 'news_' . $date;

        /** @var News[] $news */
        $news = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($date) {
            return $this->parser->parse($date);
        });

        if ($search !== null && $search !== '') {
            $searchLower = mb_strtolower($search);

            $news = array_values(
                array_filter($news, function (News $item) use ($searchLower) {
                    return str_contains(mb_strtolower($item->title), $searchLower);
                })
            );
        }

        return $news;
    }
}
