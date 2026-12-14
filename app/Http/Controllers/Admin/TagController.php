<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TagController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManage();
        $q = trim((string) $request->query('q', ''));
        $tags = Tag::query()
            ->withCount('articles')
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%'.$q.'%')->orWhere('slug', 'like', '%'.$q.'%');
            }))
            ->orderBy('name')
            ->paginate(20)->withQueryString();

        return view('admin.tags.index', [
            'title' => 'Tag — Admin LANTANG.COM',
            'tags' => $tags,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorizeManage();
        return view('admin.tags.form', [
            'title' => 'Tambah Tag — Admin LANTANG.COM',
            'tag' => new Tag(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validated($request);
        Tag::query()->create($data);
        return redirect()->route('admin.tags.index')->with('status', 'Tag berhasil dibuat.');
    }

    public function edit(Tag $tag): View
    {
        $this->authorizeManage();
        return view('admin.tags.form', [
            'title' => 'Edit Tag — Admin LANTANG.COM',
            'tag' => $tag,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validated($request, $tag);
        $tag->update($data);
        return redirect()->route('admin.tags.edit', $tag)->with('status', 'Tag berhasil diperbarui.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $this->authorizeManage();
        $tag->articles()->detach();
        $tag->delete();
        return redirect()->route('admin.tags.index')->with('status', 'Tag berhasil dihapus.');
    }

    private function validated(Request $request, ?Tag $tag = null): array
    {
        $id = $tag?->id;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'description' => ['nullable', 'string'],
        ]);
        $slug = Str::slug($data['slug'] ?: $data['name']);
        if ($slug === '') {
            throw ValidationException::withMessages(['slug' => 'Slug tidak dapat dibuat dari nama.']);
        }
        $exists = Tag::query()->where('slug', $slug)->when($id, fn ($q) => $q->where('id', '!=', $id))->exists();
        if ($exists) {
            throw ValidationException::withMessages(['slug' => 'Slug tag sudah digunakan.']);
        }
        $data['slug'] = $slug;
        return $data;
    }

    private function authorizeManage(): void
    {
        $user = auth()->user();
        if (!$user || !$user->canAccessAdminArea() || !$user->hasPermission('taxonomy.tag.manage')) {
            abort(403);
        }
    }
}
