<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationRequest;
use App\Models\ConsultationRequest;
use App\Models\LegalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationPublicController extends Controller
{
    public function create(Request $request): View
    {
        $services = LegalService::query()
            ->services()
            ->published()
            ->orderBy('title')
            ->get();

        $selectedServiceId = null;
        $preselectedSlug = trim((string) $request->query('layanan', ''));
        if ($preselectedSlug !== '') {
            $selectedServiceId = $services->firstWhere('slug', $preselectedSlug)?->id;
        }

        return view('public.consultations.create', compact('services', 'selectedServiceId'));
    }

    public function store(StoreConsultationRequest $request): RedirectResponse
    {
        ConsultationRequest::query()->create(array_merge(
            $request->validated(),
            ['status' => ConsultationRequest::STATUS_PENDING]
        ));

        return redirect()
            ->route('consultations.create')
            ->with('success', 'Permohonan konsultasi hukum Anda telah diterima. Tim Klinik Bantuan Hukum STH akan meninjau berkas dan menghubungi Anda untuk konfirmasi jadwal.');
    }
}
