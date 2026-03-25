<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\NewsService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class NewsController extends Controller
{
    public function __construct(
        private readonly NewsService $newsService,
    ) {}

    public function index(Request $request): Response
    {
        $date   = $request->query('date', now()->format('Y-m-d'));
        $search = $request->query('search');

        $news = $this->newsService->getNews($date, $search);

        return Inertia::render('News/Index', [
            'news'    => $news,
            'filters' => [
                'date'   => $date,
                'search' => $search ?? '',
            ],
        ]);
    }
}
