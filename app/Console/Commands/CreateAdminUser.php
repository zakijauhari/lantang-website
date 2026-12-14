<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create {--email= : Email admin} {--name= : Nama admin} {--role=super_admin : Role (super_admin|administrator|editor|penulis)}';

    protected $description = 'Buat akun admin LANTANG.COM secara aman (password diminta tersembunyi, tidak disimpan di log).';

    public function handle(): int
    {
        $email = (string) ($this->option('email') ?: $this->ask('Email admin'));
        $name = (string) ($this->option('name') ?: $this->ask('Nama admin'));
        $roleName = (string) ($this->option('role') ?: 'super_admin');
        $allowed = ['super_admin', 'administrator', 'editor', 'penulis'];
        if (!in_array($roleName, $allowed, true)) {
            $this->error('Role tidak valid.');
            return self::FAILURE;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');
            return self::FAILURE;
        }
        if (User::withTrashed()->where('email', $email)->exists()) {
            $this->error('Email sudah digunakan.');
            return self::FAILURE;
        }

        $password = $this->secret('Password (input tersembunyi)');
        $confirm = $this->secret('Konfirmasi password');
        if (!$password || strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');
            return self::FAILURE;
        }
        if ($password !== $confirm) {
            $this->error('Konfirmasi password tidak sama.');
            return self::FAILURE;
        }

        DB::transaction(function () use ($email, $name, $roleName, $password) {
            $user = User::query()->create([
                'name' => $name,
                'slug' => Str::slug($name) ?: null,
                'email' => $email,
                'password' => Hash::make($password),
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            $role = Role::query()->firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web'],
                ['name' => $roleName, 'guard_name' => 'web']
            );

            // attach role (spatie-like pivot)
            DB::table('model_has_roles')->insertOrIgnore([
                'role_id' => $role->id,
                'model_type' => User::class,
                'model_id' => $user->id,
            ]);
        });

        $this->info('Akun admin berhasil dibuat. Password tidak ditampilkan.');
        return self::SUCCESS;
    }
}
