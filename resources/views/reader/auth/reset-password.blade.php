<x-layouts.public :title="$title" :meta-description="'Buat password baru akun LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="auth-wrap">
        <div class="container">
            <div class="auth-card">
                <p class="eyebrow">Akun Pembaca</p>
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-lead">Masukkan password baru untuk akun Anda.</p>

                @if ($errors->any())
                    <div class="alert alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('reader.password.update') }}" class="auth-form">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-input" id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email">
                    </div>
                    <div>
                        <label class="form-label" for="password">Password Baru</label>
                        <input class="form-input" id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
                    </div>
                    <div>
                        <label class="form-label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <input class="form-input" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn-primary">Simpan Password Baru</button>
                </form>
            </div>
        </div>
    </section>
</x-layouts.public>
