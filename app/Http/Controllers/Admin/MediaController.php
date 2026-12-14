<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManage();
        $q = trim((string) $request->query('q', ''));
        $media = Media::query()
            ->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('original_name', 'like', '%'.$q.'%')
                    ->orWhere('alt_text', 'like', '%'.$q.'%')
                    ->orWhere('filename', 'like', '%'.$q.'%');
            }))
            ->latest('id')
            ->paginate(24)->withQueryString();

        return view('admin.media.index', [
            'title' => 'Media — Admin LANTANG.COM',
            'mediaItems' => $media,
            'q' => $q,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManage();
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'credit' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed, true)) {
            return back()->withErrors(['file' => 'Ekstensi file tidak diizinkan.']);
        }

        $uuid = (string) Str::uuid();
        $filename = $uuid.'.'.$ext;
        $dir = 'media/'.now()->format('Y/m');
        $disk = 'public';
        $path = $file->storeAs($dir, $filename, $disk);

        [$width, $height] = @getimagesize($file->getRealPath()) ?: [null, null];

        Media::query()->create([
            'uuid' => $uuid,
            'disk' => $disk,
            'directory' => $dir,
            'filename' => $filename,
            'original_name' => Str::limit(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 200, ''),
            'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
            'extension' => $ext,
            'size_bytes' => $file->getSize() ?: 0,
            'width' => $width,
            'height' => $height,
            'alt_text' => $request->input('alt_text'),
            'caption' => $request->input('caption'),
            'credit' => $request->input('credit'),
            'uploaded_by' => $request->user()?->id,
        ]);

        return redirect()->route('admin.media.index')->with('status', 'Media berhasil diunggah.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        $this->authorizeManage();
        $used = Article::query()->where('featured_image_id', $media->id)->orWhere('og_image_id', $media->id)->exists();
        if ($used) {
            return back()->withErrors(['media' => 'Media tidak dapat dihapus karena masih digunakan artikel.']);
        }

        $path = trim((string) $media->directory, '/').'/'.$media->filename;
        try {
            if ($media->disk && Storage::disk($media->disk)->exists($path)) {
                Storage::disk($media->disk)->delete($path);
            }
        } catch (\Throwable $e) {
            // continue soft delete record
        }

        $media->delete();
        return redirect()->route('admin.media.index')->with('status', 'Media berhasil dihapus.');
    }

    private function authorizeManage(): void
    {
        $user = auth()->user();
        if (!$user || !$user->canAccessAdminArea() || (!$user->hasPermission('media.manage_all') && !$user->hasPermission('media.upload'))) {
            abort(403);
        }
    }
}
