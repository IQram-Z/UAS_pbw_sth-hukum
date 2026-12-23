<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateConsultationRequest;
use App\Models\ConsultationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ConsultationRequestController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', ConsultationRequest::class);

        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $consultations = ConsultationRequest::query()
            ->with(['legalService', 'handler'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('applicant_name', "%{$search}%")
                        ->orWhereLike('topic', "%{$search}%")
                        ->orWhereLike('applicant_email', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.consultations.index', compact('consultations', 'status', 'search'));
    }

    public function show(ConsultationRequest $consultationRequest): View
    {
        Gate::authorize('view', $consultationRequest);

        $consultationRequest->load(['legalService', 'handler']);

        return view('admin.consultations.show', compact('consultationRequest'));
    }

    public function update(UpdateConsultationRequest $request, ConsultationRequest $consultationRequest): RedirectResponse
    {
        $consultationRequest->update(array_merge(
            $request->validated(),
            ['handled_by' => $request->user()?->id]
        ));

        return redirect()
            ->route('admin.consultations.show', $consultationRequest)
            ->with('success', 'Status tindak lanjut permohonan konsultasi berhasil diperbarui.');
    }

    public function destroy(ConsultationRequest $consultationRequest): RedirectResponse
    {
        Gate::authorize('delete', $consultationRequest);

        $consultationRequest->delete();

        return redirect()
            ->route('admin.consultations.index')
            ->with('success', 'Permohonan konsultasi berhasil dihapus.');
    }
}
