<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManage();
        $q = trim((string) $request->query('q', ''));
        $pages = Page::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', '%'.$q.'%')->orWhere('slug', 'like', '%'.$q.'%');
            }))
            ->latest('updated_at')->paginate(20)->withQueryString();
        return view('admin.pages.index', ['title' => 'Halaman — Admin LANTANG.COM', 'pages' => $pages, 'q' => $q]);
    }

    public function create(): View
    {
        $this->authorizeManage();
        return view('admin.pages.form', [
            'title' => 'Tambah Halaman — Admin LANTANG.COM',
            'page' => new Page(['status' => 'draft', 'template' => 'default']),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validated($request);
        $data['author_id'] = $request->user()?->id;
        if (array_key_exists('body', $data)) {
            $data['body'] = \App\Support\HtmlSanitizer::sanitize($data['body']);
        }
        Page::query()->create($data);
        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dibuat.');
    }

    public function edit(Page $page): View
    {
        $this->authorizeManage();
        return view('admin.pages.form', ['title' => 'Edit Halaman — Admin LANTANG.COM', 'page' => $page, 'mode' => 'edit']);
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validated($request, $page);
        if (array_key_exists('body', $data)) {
            $data['body'] = \App\Support\HtmlSanitizer::sanitize($data['body']);
        }
        $page->update($data);
        return redirect()->route('admin.pages.edit', $page)->with('status', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->authorizeManage();
        $page->delete();
        return redirect()->route('admin.pages.index')->with('status', 'Halaman berhasil dihapus (soft delete).');
    }

    private function validated(Request $request, ?Page $page = null): array
    {
        $id = $page?->id;
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'excerpt' => ['nullable', 'string'],
            'body' => ['nullable', 'string'],
            'template' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'string', Rule::in(['draft', 'published', 'archived'])],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);
        $slug = Str::slug($data['slug'] ?: $data['title']);
        if ($slug === '') {
            throw ValidationException::withMessages(['slug' => 'Slug tidak dapat dibuat dari judul.']);
        }
        $exists = Page::withTrashed()->where('slug', $slug)->when($id, fn ($q) => $q->where('id', '!=', $id))->exists();
        if ($exists) {
            throw ValidationException::withMessages(['slug' => 'Slug halaman sudah digunakan.']);
        }
        $data['slug'] = $slug;
        $data['template'] = $data['template'] ?: 'default';
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = $page?->published_at ?? now();
        }
        return $data;
    }

    private function authorizeManage(): void
    {
        $user = auth()->user();
        if (!$user || !$user->canAccessAdminArea() || !$user->hasPermission('page.manage')) {
            abort(403);
        }
    }
}
