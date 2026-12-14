<x-layouts.public :title="$title" :meta-description="'Edit profil pembaca LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => 'profile'])
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-error">{{ $errors->first() }}</div>
                    @endif
                    <div class="account-card">
                        <p class="eyebrow">Profil</p>
                        <h1 class="account-card-title">Edit Profil</h1>
                        <p class="auth-lead">Perbarui nama dan foto profil Anda.</p>

                        <form method="POST" action="{{ route('reader.profile.update') }}" class="auth-form" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="form-label" for="name">Nama</label>
                                <input class="form-input" id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="120">
                            </div>
                            <div>
                                <label class="form-label" for="bio">Bio singkat (opsional)</label>
                                <textarea class="form-input" id="bio" name="bio" rows="3" maxlength="500">{{ old('bio', $user->bio) }}</textarea>
                            </div>
                            <div>
                                <label class="form-label" for="avatar">Foto profil (opsional)</label>
                                @if($user->avatar)
                                    <div class="account-avatar-row" style="margin:8px 0 12px;">
                                        <img class="account-avatar" src="{{ $user->avatar->url() }}" alt="Foto profil saat ini">
                                        <label class="form-note"><input type="checkbox" name="remove_avatar" value="1"> Hapus foto profil</label>
                                    </div>
                                @endif
                                <input class="form-input" id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                <p class="form-note">JPG/PNG/WebP, maksimal 2 MB.</p>
                            </div>
                            <button type="submit" class="btn-primary">Simpan Profil</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
