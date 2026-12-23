<?php

namespace App\Http\Controllers;

use App\Models\LegalCategory;
use App\Models\LegalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalArticlePublicController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));
        $year = $request->integer('tahun') ?: null;

        $articles = LegalService::query()
            ->articles()
            ->published()
            ->with(['category', 'author'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('title', "%{$search}%")
                        ->orWhereLike('summary', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->when($year !== null, function ($query) use ($year): void {
                $query->whereYear('published_at', $year);
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = LegalCategory::query()->orderBy('name')->get();

        $availableYears = LegalService::query()
            ->articles()
            ->published()
            ->whereNotNull('published_at')
            ->pluck('published_at')
            ->map(fn ($date) => $date->year)
            ->unique()
            ->sortDesc()
            ->values();

        return view('public.articles.index', compact(
            'articles',
            'categories',
            'availableYears',
            'search',
            'categorySlug',
            'year'
        ));
    }

    public function show(LegalService $legalService): View
    {
        abort_unless(
            $legalService->type === LegalService::TYPE_ARTICLE
            && $legalService->status === LegalService::STATUS_PUBLISHED,
            404
        );

        $legalService->load(['category', 'author', 'references']);

        $relatedArticles = LegalService::query()
            ->articles()
            ->published()
            ->where('id', '!=', $legalService->id)
            ->where('legal_category_id', $legalService->legal_category_id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.articles.show', compact('legalService', 'relatedArticles'));
    }
}
