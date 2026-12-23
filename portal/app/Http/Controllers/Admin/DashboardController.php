<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationRequest;
use App\Models\LegalCategory;
use App\Models\LegalReference;
use App\Models\LegalService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'services_total' => LegalService::query()->services()->count(),
            'services_published' => LegalService::query()->services()->published()->count(),
            'articles_total' => LegalService::query()->articles()->count(),
            'articles_published' => LegalService::query()->articles()->published()->count(),
            'drafts_total' => LegalService::query()->draft()->count(),
            'categories_total' => LegalCategory::query()->count(),
            'references_total' => LegalReference::query()->count(),
            'consultations_pending' => ConsultationRequest::query()
                ->where('status', ConsultationRequest::STATUS_PENDING)
                ->count(),
            'consultations_total' => ConsultationRequest::query()->count(),
        ];

        $recentContents = LegalService::query()
            ->with('category')
            ->latest('updated_at')
            ->limit(6)
            ->get();

        $recentConsultations = ConsultationRequest::query()
            ->with('legalService')
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentContents', 'recentConsultations'));
    }
}
