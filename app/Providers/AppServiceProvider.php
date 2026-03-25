<?php

namespace App\Providers;

use App\Contracts\NewsParserInterface;
use App\Parsers\KaktusMediaParser;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(NewsParserInterface::class, KaktusMediaParser::class);
    }

    public function boot(): void
    {
        //
    }
}
