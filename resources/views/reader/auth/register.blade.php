<x-layouts.public :title="$title" :meta-description="'Daftar akun pembaca LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="auth-wrap">
        <div class="container">
            <div class="auth-card">
                <p class="eyebrow">Akun Pembaca</p>
                <h1 class="auth-title">Daftar</h1>
                <p class="auth-lead">Buat akun untuk menyimpan profil dan ikut berdiskusi dengan santun.</p>

                @if ($errors->any())
                    <div class="alert alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('reader.register.submit') }}" class="auth-form">
                    @csrf
                    <div>
                        <label class="form-label" for="name">Nama</label>
                        <input class="form-input" id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120" autocomplete="name" autofocus>
                    </div>
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email">
                    </div>
                    <div>
                        <label class="form-label" for="password">Password</label>
                        <input class="form-input" id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
                        <p class="form-note">Minimal 8 karakter.</p>
                    </div>
                    <div>
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input class="form-input" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn-primary">Buat Akun</button>
                </form>

                <div class="auth-footer">
                    Sudah punya akun? <a class="inline-link" href="{{ route('reader.login') }}">Masuk</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
