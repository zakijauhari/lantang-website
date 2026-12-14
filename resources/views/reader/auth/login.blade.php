<x-layouts.public :title="$title" :meta-description="'Masuk ke akun pembaca LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="auth-wrap">
        <div class="container">
            <div class="auth-card">
                <p class="eyebrow">Akun Pembaca</p>
                <h1 class="auth-title">Masuk</h1>
                <p class="auth-lead">Masuk untuk mengelola profil dan komentar Anda di LANTANG.COM.</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('reader.login.submit') }}" class="auth-form">
                    @csrf
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    </div>
                    <div>
                        <label class="form-label" for="password">Password</label>
                        <input class="form-input" id="password" name="password" type="password" required autocomplete="current-password">
                    </div>
                    <div class="auth-actions">
                        <label class="form-note"><input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}> Ingat saya</label>
                        <a class="inline-link" href="{{ route('reader.password.request') }}">Lupa password?</a>
                    </div>
                    <button type="submit" class="btn-primary">Masuk</button>
                </form>

                <div class="auth-footer">
                    Belum punya akun? <a class="inline-link" href="{{ route('reader.register') }}">Daftar</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
