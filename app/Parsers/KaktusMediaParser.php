<?php

declare(strict_types=1);

namespace App\Parsers;

use App\Contracts\NewsParserInterface;
use App\Dto\News;
use Illuminate\Support\Facades\Http;
use Symfony\Component\DomCrawler\Crawler;

final class KaktusMediaParser implements NewsParserInterface
{
    private const BASE_URL = 'https://kaktus.media';

    /**
     * @return News[]
     */
    public function parse(string $date): array
    {
        $url = self::BASE_URL . '/news:date/' . $date;

        $response = Http::timeout(15)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            ])
            ->get($url);

        if (!$response->successful()) {
            return [];
        }

        $crawler = new Crawler($response->body());

        return $this->extractNews($crawler, $date);
    }

    /**
     * @return News[]
     */
    private function extractNews(Crawler $crawler, string $date): array
    {
        $news = [];

        $crawler->filter('.Dashboard-Content-Card')->each(function (Crawler $node) use (&$news, $date) {
            $linkNode = $node->filter('.Dashboard-Content-Card--name');

            if ($linkNode->count() === 0) {
                return;
            }

            $title = trim($linkNode->text(''));
            $href  = $linkNode->attr('href') ?? '';
            $url   = str_starts_with($href, 'http') ? $href : self::BASE_URL . $href;

            $image = null;
            $imgNode = $node->filter('img');
            if ($imgNode->count() > 0) {
                $src = $imgNode->attr('data-src') ?? $imgNode->attr('src') ?? null;
                if ($src && !str_contains($src, 'data:image')) {
                    $image = str_starts_with($src, 'http') ? $src : self::BASE_URL . $src;
                }
            }

            if ($title !== '') {
                $news[] = new News(
                    date: $date,
                    title: $title,
                    url: $url,
                    image: $image,
                );
            }
        });

        return $news;
    }
}
