<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'studyPrograms' => $studyPrograms,
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', [
            'studyProgram' => new StudyProgram(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama program studi wajib diisi.',
            'level.required' => 'Jenjang wajib diisi.',
        ]);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['name'];

        StudyProgram::query()->create([
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique(StudyProgram::class, $slugSource),
            'level' => $validated['level'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', [
            'studyProgram' => $studyProgram,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'level' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama program studi wajib diisi.',
            'level.required' => 'Jenjang wajib diisi.',
        ]);

        $slugSource = trim((string) ($validated['slug'] ?? '')) !== ''
            ? $validated['slug']
            : $validated['name'];

        $studyProgram->update([
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique(StudyProgram::class, $slugSource, $studyProgram->id),
            'level' => $validated['level'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
