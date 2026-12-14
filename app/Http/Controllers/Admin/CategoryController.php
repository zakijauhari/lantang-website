<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManage();
        $q = trim((string) $request->query('q', ''));
        $categories = Category::query()
            ->withCount('articles')
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%'.$q.'%')->orWhere('slug', 'like', '%'.$q.'%');
            }))
            ->orderBy('sort_order')->orderBy('name')
            ->paginate(20)->withQueryString();

        return view('admin.categories.index', [
            'title' => 'Kategori — Admin LANTANG.COM',
            'categories' => $categories,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        $this->authorizeManage();
        return view('admin.categories.form', [
            'title' => 'Tambah Kategori — Admin LANTANG.COM',
            'category' => new Category(['is_active' => true, 'show_in_menu' => false, 'sort_order' => 0]),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validated($request);
        Category::query()->create($data);
        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil dibuat.');
    }

    public function edit(Category $category): View
    {
        $this->authorizeManage();
        return view('admin.categories.form', [
            'title' => 'Edit Kategori — Admin LANTANG.COM',
            'category' => $category,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validated($request, $category);
        $category->update($data);
        return redirect()->route('admin.categories.edit', $category)->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->authorizeManage();
        $count = $category->articles()->count();
        if ($count > 0) {
            return back()->withErrors(['category' => "Kategori tidak dapat dihapus karena masih dipakai oleh {$count} artikel."]);
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil dihapus.');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $id = $category?->id;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:7'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['nullable', 'boolean'],
            'show_in_menu' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
        ]);
        $slug = Str::slug($data['slug'] ?: $data['name']);
        if ($slug === '') {
            throw ValidationException::withMessages(['slug' => 'Slug tidak dapat dibuat dari nama.']);
        }
        $exists = Category::withTrashed()->where('slug', $slug)->when($id, fn ($q) => $q->where('id', '!=', $id))->exists();
        if ($exists) {
            throw ValidationException::withMessages(['slug' => 'Slug kategori sudah digunakan.']);
        }
        $data['slug'] = $slug;
        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_menu'] = $request->boolean('show_in_menu');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        return $data;
    }

    private function authorizeManage(): void
    {
        $user = auth()->user();
        if (!$user || !$user->canAccessAdminArea() || !$user->hasPermission('taxonomy.category.manage')) {
            abort(403);
        }
    }
}
