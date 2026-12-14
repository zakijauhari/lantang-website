<?php

namespace App\Http\Controllers\Reader;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadMissing('avatar');
        return view('reader.account.index', [
            'title' => 'Akun Saya �?" LANTANG.COM',
            'user' => $user,
        ]);
    }

    public function editProfile(Request $request): View
    {
        $user = $request->user()->loadMissing('avatar');
        return view('reader.account.profile', [
            'title' => 'Profil Saya �?" LANTANG.COM',
            'user' => $user,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_avatar' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama terlalu panjang.',
            'bio.max' => 'Bio maksimal 500 karakter.',
            'avatar.image' => 'Foto profil harus berupa gambar.',
            'avatar.mimes' => 'Format foto profil harus JPG, PNG, atau WebP.',
            'avatar.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        $data = [
            'name' => $validated['name'],
            'bio' => $validated['bio'] ?? null,
        ];

        if ($request->boolean('remove_avatar') && $user->avatar_media_id) {
            $data['avatar_media_id'] = null;
        }

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = Str::uuid()->toString().'.'.$ext;
            $dir = 'avatars/'.date('Y/m');
            $path = $file->storeAs($dir, $filename, 'public');

            $media = Media::create([
                'uuid' => (string) Str::uuid(),
                'disk' => 'public',
                'directory' => $dir,
                'filename' => $filename,
                'original_name' => Str::limit($file->getClientOriginalName(), 255, ''),
                'mime_type' => $file->getMimeType() ?: 'image/jpeg',
                'extension' => $ext,
                'size_bytes' => $file->getSize() ?: 0,
                'width' => null,
                'height' => null,
                'alt_text' => 'Foto profil '.$user->name,
                'uploaded_by' => $user->id,
            ]);
            $data['avatar_media_id'] = $media->id;
        }

        $user->update($data);

        return redirect()->route('reader.profile.edit')->with('status', 'Profil berhasil diperbarui.');
    }

    public function settings(Request $request): View
    {
        return view('reader.account.settings', [
            'title' => 'Pengaturan Akun �?" LANTANG.COM',
            'user' => $request->user(),
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        $user = $request->user();
        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        $request->session()->regenerate();

        return redirect()->route('reader.settings')->with('status', 'Password berhasil diperbarui.');
    }

    public function bookmarks(Request $request): View
    {
        return view('reader.account.blocked-feature', [
            'title' => 'Bookmark �?" LANTANG.COM',
            'user' => $request->user(),
            'featureTitle' => 'Bookmark',
            'featureMessage' => 'Fitur bookmark belum dapat diaktifkan karena tabel penyimpanan bookmark belum tersedia pada schema database saat ini. Fitur ini ditandai BLOCKED dan membutuhkan persetujuan perubahan schema.',
        ]);
    }

    public function readingHistory(Request $request): View
    {
        return view('reader.account.blocked-feature', [
            'title' => 'Riwayat Bacaan �?" LANTANG.COM',
            'user' => $request->user(),
            'featureTitle' => 'Riwayat Bacaan',
            'featureMessage' => 'Fitur riwayat bacaan belum dapat diaktifkan karena tabel riwayat bacaan belum tersedia pada schema database saat ini. Fitur ini ditandai BLOCKED dan membutuhkan persetujuan perubahan schema.',
        ]);
    }
}
