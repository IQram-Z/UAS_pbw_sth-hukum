<?php

namespace App\Http\Controllers;

use App\Models\LegalCategory;
use App\Models\LegalService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featuredServices = LegalService::query()
            ->services()
            ->published()
            ->with('category')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $latestArticles = LegalService::query()
            ->articles()
            ->published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        $stats = [
            'services_count' => LegalService::query()->services()->published()->count(),
            'articles_count' => LegalService::query()->articles()->published()->count(),
            'categories_count' => LegalCategory::query()->count(),
        ];

        return view('public.home', compact('featuredServices', 'latestArticles', 'stats'));
    }
}
