<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLegalServiceRequest;
use App\Http\Requests\Admin\UpdateLegalServiceRequest;
use App\Models\LegalCategory;
use App\Models\LegalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LegalServiceController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', LegalService::class);

        $search = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));
        $status = trim((string) $request->query('status', ''));

        $items = LegalService::query()
            ->with(['category', 'author'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->whereLike('title', "%{$search}%")
                        ->orWhereLike('slug', "%{$search}%");
                });
            })
            ->when($type !== '', fn ($query) => $query->where('type', $type))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.legal-services.index', compact('items', 'search', 'type', 'status'));
    }

    public function create(): View
    {
        Gate::authorize('create', LegalService::class);

        $categories = LegalCategory::query()->orderBy('name')->get();

        return view('admin.legal-services.create', compact('categories'));
    }

    public function store(StoreLegalServiceRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['thumbnail', 'attachment']);
        $data['author_id'] = $request->user()?->id;

        if ($data['type'] === LegalService::TYPE_ARTICLE) {
            $data['service_type'] = null;
            $data['availability_status'] = null;
        }

        if ($data['status'] === LegalService::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $disk = $this->mediaDisk();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('legal-services/thumbnails', $disk);
        }

        if ($request->hasFile('attachment')) {
            $data['attachment_path'] = $request->file('attachment')->store('legal-services/attachments', $disk);
        }

        LegalService::query()->create($data);

        return redirect()
            ->route('admin.legal-services.index')
            ->with('success', 'Entri layanan atau artikel hukum berhasil ditambahkan.');
    }

    public function edit(LegalService $legalService): View
    {
        Gate::authorize('update', $legalService);

        $categories = LegalCategory::query()->orderBy('name')->get();

        return view('admin.legal-services.edit', compact('legalService', 'categories'));
    }

    public function update(UpdateLegalServiceRequest $request, LegalService $legalService): RedirectResponse
    {
        $data = $request->safe()->except(['thumbnail', 'attachment', 'remove_thumbnail', 'remove_attachment']);

        if ($data['type'] === LegalService::TYPE_ARTICLE) {
            $data['service_type'] = null;
            $data['availability_status'] = null;
        }

        if ($data['status'] === LegalService::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = $legalService->published_at ?? now();
        }

        $disk = $this->mediaDisk();

        if ($request->boolean('remove_thumbnail') && $legalService->thumbnail_path) {
            $this->deleteMediaFile($legalService->thumbnail_path);
            $data['thumbnail_path'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($legalService->thumbnail_path) {
                $this->deleteMediaFile($legalService->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail')->store('legal-services/thumbnails', $disk);
        }

        if ($request->boolean('remove_attachment') && $legalService->attachment_path) {
            $this->deleteMediaFile($legalService->attachment_path);
            $data['attachment_path'] = null;
        }

        if ($request->hasFile('attachment')) {
            if ($legalService->attachment_path) {
                $this->deleteMediaFile($legalService->attachment_path);
            }
            $data['attachment_path'] = $request->file('attachment')->store('legal-services/attachments', $disk);
        }

        $legalService->update($data);

        return redirect()
            ->route('admin.legal-services.index')
            ->with('success', 'Perubahan entri layanan atau artikel hukum berhasil disimpan.');
    }

    public function destroy(LegalService $legalService): RedirectResponse
    {
        Gate::authorize('delete', $legalService);

        if ($legalService->thumbnail_path) {
            $this->deleteMediaFile($legalService->thumbnail_path);
        }

        if ($legalService->attachment_path) {
            $this->deleteMediaFile($legalService->attachment_path);
        }

        $legalService->delete();

        return redirect()
            ->route('admin.legal-services.index')
            ->with('success', 'Entri layanan atau artikel hukum berhasil dihapus.');
    }

    protected function mediaDisk(): string
    {
        return (string) config('filesystems.media_disk', 'public');
    }

    protected function deleteMediaFile(string $path): void
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        Storage::disk($this->mediaDisk())->delete($path);
    }
}
