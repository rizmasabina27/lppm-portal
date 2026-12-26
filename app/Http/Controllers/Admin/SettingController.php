<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'sambutan' => Setting::getValue('sambutan', ''),
            'visi' => Setting::getValue('visi', ''),
            'misi' => Setting::getValue('misi', ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sambutan' => ['nullable', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
        ]);

        foreach (Setting::KEYS as $key) {
            Setting::setValue($key, $validated[$key] ?? '');
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Profil & pengaturan LPPM berhasil disimpan.');
    }
}
