<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLegalReferenceRequest;
use App\Http\Requests\Admin\UpdateLegalReferenceRequest;
use App\Models\LegalReference;
use App\Models\LegalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LegalReferenceController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', LegalReference::class);

        $references = LegalReference::query()
            ->with('legalService')
            ->latest('updated_at')
            ->paginate(10);

        return view('admin.references.index', compact('references'));
    }

    public function create(): View
    {
        Gate::authorize('create', LegalReference::class);

        $legalServices = LegalService::query()->orderBy('title')->get();

        return view('admin.references.create', compact('legalServices'));
    }

    public function store(StoreLegalReferenceRequest $request): RedirectResponse
    {
        LegalReference::query()->create($request->validated());

        return redirect()
            ->route('admin.references.index')
            ->with('success', 'Dasar hukum / peraturan rujukan berhasil ditambahkan.');
    }

    public function edit(LegalReference $legalReference): View
    {
        Gate::authorize('update', $legalReference);

        $legalServices = LegalService::query()->orderBy('title')->get();

        return view('admin.references.edit', compact('legalReference', 'legalServices'));
    }

    public function update(UpdateLegalReferenceRequest $request, LegalReference $legalReference): RedirectResponse
    {
        $legalReference->update($request->validated());

        return redirect()
            ->route('admin.references.index')
            ->with('success', 'Perubahan referensi hukum berhasil disimpan.');
    }

    public function destroy(LegalReference $legalReference): RedirectResponse
    {
        Gate::authorize('delete', $legalReference);

        $legalReference->delete();

        return redirect()
            ->route('admin.references.index')
            ->with('success', 'Referensi hukum berhasil dihapus.');
    }
}
