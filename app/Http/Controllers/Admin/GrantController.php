<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grant;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GrantController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));
        $status = trim((string) $request->query('status', ''));

        if (! in_array($category, Grant::CATEGORIES, true)) {
            $category = '';
        }

        if (! in_array($status, Grant::STATUSES, true)) {
            $status = '';
        }

        $grants = Grant::query()
            ->when($search !== '', fn ($query) => $query->searchTitle($search))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($status !== '', fn ($query) => $query->filterStatus($status))
            ->orderBy('close_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.grants.index', [
            'grants' => $grants,
            'search' => $search,
            'category' => $category,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.grants.form', [
            'grant' => new Grant(['category' => Grant::CATEGORY_RESEARCH]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGrant($request);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['title'];

        Grant::query()->create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => SlugGenerator::unique(Grant::class, $slugSource),
            'category' => $validated['category'],
            'provider' => $validated['provider'],
            'description' => $validated['description'],
            'requirements' => $validated['requirements'] ?? null,
            'max_funding' => $validated['max_funding'] ?? null,
            'open_date' => $validated['open_date'],
            'close_date' => $validated['close_date'],
            'document_url' => $validated['document_url'] ?? null,
        ]);

        return redirect()
            ->route('admin.grants.index')
            ->with('success', 'Info hibah berhasil ditambahkan.');
    }

    public function edit(Grant $grant): View
    {
        return view('admin.grants.form', [
            'grant' => $grant,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Grant $grant): RedirectResponse
    {
        $validated = $this->validateGrant($request);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['title'];

        $grant->update([
            'title' => $validated['title'],
            'slug' => SlugGenerator::unique(Grant::class, $slugSource, $grant->id),
            'category' => $validated['category'],
            'provider' => $validated['provider'],
            'description' => $validated['description'],
            'requirements' => $validated['requirements'] ?? null,
            'max_funding' => $validated['max_funding'] ?? null,
            'open_date' => $validated['open_date'],
            'close_date' => $validated['close_date'],
            'document_url' => $validated['document_url'] ?? null,
        ]);

        return redirect()
            ->route('admin.grants.index')
            ->with('success', 'Info hibah berhasil diperbarui.');
    }

    public function destroy(Grant $grant): RedirectResponse
    {
        $grant->delete();

        return redirect()
            ->route('admin.grants.index')
            ->with('success', 'Info hibah berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGrant(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(Grant::CATEGORIES)],
            'provider' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
            'max_funding' => ['nullable', 'integer', 'min:0'],
            'open_date' => ['required', 'date'],
            'close_date' => ['required', 'date', 'after_or_equal:open_date'],
            'document_url' => ['nullable', 'url:http,https', 'max:2048'],
        ], [
            'title.required' => 'Judul hibah wajib diisi.',
            'category.required' => 'Jenis hibah wajib dipilih.',
            'category.in' => 'Jenis hibah harus penelitian atau pengabdian.',
            'provider.required' => 'Pemberi dana wajib diisi.',
            'description.required' => 'Deskripsi hibah wajib diisi.',
            'max_funding.integer' => 'Dana maksimal harus berupa angka bulat (Rupiah).',
            'max_funding.min' => 'Dana maksimal tidak boleh bernilai negatif.',
            'open_date.required' => 'Tanggal buka wajib diisi.',
            'close_date.required' => 'Tanggal tutup wajib diisi.',
            'close_date.after_or_equal' => 'Tanggal tutup tidak boleh lebih awal dari tanggal buka.',
            'document_url.url' => 'URL dokumen panduan harus berupa tautan http atau https yang valid.',
        ]);
    }
}
