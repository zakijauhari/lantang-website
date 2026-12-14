<?php

namespace App\Http\Controllers\Reader;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('reader.account');
        }
        return view('reader.auth.register', ['title' => 'Daftar �?" LANTANG.COM']);
    }

    public function register(Request $request): RedirectResponse
    {
        $key = 'reader-register:'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.']);
        }
        RateLimiter::hit($key, 600);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'password' => $validated['password'],
            'status' => 'active',
        ]);

        $role = Role::firstOrCreate(['name' => 'reader', 'guard_name' => 'web']);
        // Assign reader role only (do not touch other roles/permissions)
        $user->roles()->syncWithoutDetaching([$role->id => ['model_type' => User::class]]);

        Auth::login($user);
        $request->session()->regenerate();
        RateLimiter::clear($key);

        return redirect()->route('reader.account')->with('status', 'Akun berhasil dibuat. Selamat datang di LANTANG.COM.');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            return $user && $user->isAdmin() ? redirect()->route('admin.dashboard') : redirect()->route('reader.account');
        }
        return view('reader.auth.login', ['title' => 'Masuk �?" LANTANG.COM']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $key = 'reader-login:'.Str::lower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik."]);
        }

        if (!Auth::attempt(['email' => Str::lower($credentials['email']), 'password' => $credentials['password']], $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password tidak valid.']);
        }

        $user = Auth::user();
        if (!$user || $user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            RateLimiter::hit($key, 60);
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password tidak valid.']);
        }

        // Do not allow using reader login flow to gain admin access expectations; but same account may be admin.
        // If admin, send to admin dashboard; if reader, to account. Both are authenticated sessions.
        RateLimiter::clear($key);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('reader.account'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('status', 'Anda telah keluar.');
    }

    public function showForgotPassword(): View
    {
        return view('reader.auth.forgot-password', ['title' => 'Lupa Password �?" LANTANG.COM']);
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email', 'max:255']], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $key = 'pwd-reset:'.sha1(Str::lower($request->input('email')).'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.']);
        }
        RateLimiter::hit($key, 300);

        try {
            $status = Password::sendResetLink($request->only('email'));
            // Always return generic success-style message to avoid account enumeration.
            if ($status === Password::RESET_LINK_SENT || $status === Password::INVALID_USER) {
                return back()->with('status', 'Jika email terdaftar, tautan reset password telah dikirim.');
            }
            return back()->with('status', 'Jika email terdaftar, tautan reset password telah dikirim.');
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['email' => 'Layanan reset password belum dapat digunakan saat ini. Silakan coba lagi nanti.']);
        }
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('reader.auth.reset-password', [
            'title' => 'Reset Password �?" LANTANG.COM',
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ], [
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('reader.login')->with('status', 'Password berhasil direset. Silakan masuk.');
        }

        return back()->withInput($request->only('email'))
            ->withErrors(['email' => 'Tautan reset password tidak valid atau sudah kedaluwarsa.']);
    }
}
