<?php

namespace App\Http\Controllers;

use App\Models\LegalCategory;
use App\Models\LegalService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalServicePublicController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));
        $serviceType = trim((string) $request->query('jenis', ''));
        $availability = trim((string) $request->query('ketersediaan', ''));

        $services = LegalService::query()
            ->services()
            ->published()
            ->with('category')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('title', "%{$search}%")
                        ->orWhereLike('summary', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug): void {
                $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            })
            ->when($serviceType !== '', function ($query) use ($serviceType): void {
                $query->where('service_type', $serviceType);
            })
            ->when($availability !== '', function ($query) use ($availability): void {
                $query->where('availability_status', $availability);
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = LegalCategory::query()->orderBy('name')->get();

        $serviceTypes = LegalService::query()
            ->services()
            ->published()
            ->whereNotNull('service_type')
            ->distinct()
            ->orderBy('service_type')
            ->pluck('service_type');

        return view('public.services.index', compact(
            'services',
            'categories',
            'serviceTypes',
            'search',
            'categorySlug',
            'serviceType',
            'availability'
        ));
    }

    public function show(LegalService $legalService): View
    {
        abort_unless(
            $legalService->type === LegalService::TYPE_SERVICE
            && $legalService->status === LegalService::STATUS_PUBLISHED,
            404
        );

        $legalService->load(['category', 'author', 'references']);

        $relatedServices = LegalService::query()
            ->services()
            ->published()
            ->where('id', '!=', $legalService->id)
            ->where('legal_category_id', $legalService->legal_category_id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.services.show', compact('legalService', 'relatedServices'));
    }
}
