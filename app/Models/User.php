<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'name', 'slug', 'username', 'email', 'email_verified_at', 'bio', 'job_title',
        'phone', 'social_links', 'avatar_media_id', 'status', 'suspended_at',
        'suspension_reason', 'last_login_at', 'last_login_ip_hash', 'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'last_login_ip_hash',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'suspended_at' => 'datetime',
            'last_login_at' => 'datetime',
            'social_links' => 'array',
            'password' => 'hashed',
        ];
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'avatar_media_id');
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'model_has_roles', 'model_id', 'role_id')
            ->wherePivot('model_type', self::class);
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'model_has_permissions', 'model_id', 'permission_id')
            ->wherePivot('model_type', self::class);
    }

    public function hasRole(string|array $roles): bool
    {
        return \App\Support\Rbac::hasRole($this, $roles);
    }

    public function hasAnyRole(array $roles): bool
    {
        return $this->hasRole($roles);
    }

    public function hasPermission(string $permission): bool
    {
        return \App\Support\Rbac::hasPermission($this, $permission);
    }

    public function isAdmin(): bool
    {
        // Backward-compatible name: means "can access admin area".
        // Does NOT imply editorial publish/final-approval authority.
        return \App\Support\Rbac::canAccessAdminArea($this);
    }

    public function canAccessAdminArea(): bool
    {
        return \App\Support\Rbac::canAccessAdminArea($this);
    }

    public function canManageEditorial(): bool
    {
        return \App\Support\Rbac::canManageEditorialContent($this)
            || $this->hasPermission('article.update')
            || $this->hasPermission('taxonomy.category.manage');
    }

    public function canPublish(): bool
    {
        // Owner decision: Editor-in-Chief holds final publication approval.
        return \App\Support\Rbac::canPublishFinal($this);
    }

    public function canApproveFinalPublication(): bool
    {
        return \App\Support\Rbac::canPublishFinal($this);
    }

    public function isTechnicalAdmin(): bool
    {
        return $this->hasRole(\App\Support\Rbac::ROLE_TECH_ADMIN);
    }

    /** @return list<string> */
    public function roleNames(): array
    {
        return \App\Support\Rbac::roleNamesForUser($this);
    }
}
