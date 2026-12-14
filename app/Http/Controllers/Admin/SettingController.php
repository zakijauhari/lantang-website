<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): View
    {
        $this->authorizeManage();
        $settings = Setting::query()->orderBy('group_name')->orderBy('key')->get();
        return view('admin.settings.index', [
            'title' => 'Pengaturan — Admin LANTANG.COM',
            'settings' => $settings,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->authorizeManage();
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*.id' => ['required', 'integer', 'exists:settings,id'],
            'settings.*.value' => ['nullable', 'string'],
        ]);

        foreach ($data['settings'] as $row) {
            Setting::query()->where('id', $row['id'])->update([
                'value' => $row['value'] ?? null,
                'updated_by' => $request->user()?->id,
                'updated_at' => now(),
            ]);
        }

        return redirect()->route('admin.settings.index')->with('status', 'Pengaturan berhasil disimpan.');
    }

    private function authorizeManage(): void
    {
        $user = auth()->user();
        if (!$user || !$user->canAccessAdminArea() || !$user->hasPermission('settings.manage')) {
            abort(403);
        }
    }
}
