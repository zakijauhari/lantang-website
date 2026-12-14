<x-layouts.public :title="$title" :meta-description="'Pengaturan akun pembaca LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => 'settings'])
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-error">{{ $errors->first() }}</div>
                    @endif
                    <div class="account-card">
                        <p class="eyebrow">Pengaturan</p>
                        <h1 class="account-card-title">Ubah Password</h1>
                        <p class="auth-lead">Gunakan password yang kuat dan jangan bagikan ke siapa pun.</p>

                        <form method="POST" action="{{ route('reader.password.change') }}" class="auth-form">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="form-label" for="current_password">Password Saat Ini</label>
                                <input class="form-input" id="current_password" name="current_password" type="password" required autocomplete="current-password">
                            </div>
                            <div>
                                <label class="form-label" for="password">Password Baru</label>
                                <input class="form-input" id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
                            </div>
                            <div>
                                <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                                <input class="form-input" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn-primary">Simpan Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
