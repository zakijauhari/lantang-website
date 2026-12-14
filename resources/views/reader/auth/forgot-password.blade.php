<x-layouts.public :title="$title" :meta-description="'Reset password akun LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="auth-wrap">
        <div class="container">
            <div class="auth-card">
                <p class="eyebrow">Akun Pembaca</p>
                <h1 class="auth-title">Lupa Password</h1>
                <p class="auth-lead">Masukkan email Anda. Jika terdaftar, kami akan mengirim tautan reset password.</p>

                @if (session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('reader.password.email') }}" class="auth-form">
                    @csrf
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input class="form-input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    </div>
                    <button type="submit" class="btn-primary">Kirim Tautan Reset</button>
                </form>

                <div class="auth-footer">
                    <a class="inline-link" href="{{ route('reader.login') }}">Kembali ke masuk</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
