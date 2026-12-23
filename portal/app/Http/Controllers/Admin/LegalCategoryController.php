<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLegalCategoryRequest;
use App\Http\Requests\Admin\UpdateLegalCategoryRequest;
use App\Models\LegalCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LegalCategoryController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', LegalCategory::class);

        $categories = LegalCategory::query()
            ->withCount('legalServices')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        Gate::authorize('create', LegalCategory::class);

        return view('admin.categories.create');
    }

    public function store(StoreLegalCategoryRequest $request): RedirectResponse
    {
        LegalCategory::query()->create($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori bidang hukum berhasil ditambahkan.');
    }

    public function edit(LegalCategory $legalCategory): View
    {
        Gate::authorize('update', $legalCategory);

        return view('admin.categories.edit', compact('legalCategory'));
    }

    public function update(UpdateLegalCategoryRequest $request, LegalCategory $legalCategory): RedirectResponse
    {
        $legalCategory->update($request->validated());

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Perubahan kategori hukum berhasil disimpan.');
    }

    public function destroy(LegalCategory $legalCategory): RedirectResponse
    {
        Gate::authorize('delete', $legalCategory);

        if ($legalCategory->legalServices()->exists()) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh layanan atau artikel hukum.');
        }

        $legalCategory->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori hukum berhasil dihapus.');
    }
}
