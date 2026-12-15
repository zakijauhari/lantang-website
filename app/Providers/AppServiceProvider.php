<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\User;
use App\Support\Rbac;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            // No implicit super-user bypass. DB/role-map permission resolver handles decisions.
            return null;
        });

        Gate::define('admin.access', fn (User $user) => $user->canAccessAdminArea());
        Gate::define('settings.manage', fn (User $user) => $user->hasPermission('settings.manage'));
        Gate::define('roles.manage', fn (User $user) => $user->hasPermission('roles.manage'));
        Gate::define('users.manage', fn (User $user) => $user->hasPermission('users.manage'));

        Gate::define('article.viewAny', function (User $user) {
            return $user->hasPermission('article.view') || $user->hasPermission('article.view_own') || $user->hasPermission('article.create');
        });

        Gate::define('article.create', function (User $user) {
            return $user->hasPermission('article.create');
        });

        Gate::define('article.update', function (User $user, Article $article) {
            if ($user->hasPermission('article.update')) {
                return true;
            }

            // Permission name is explicit: only own draft content may be edited by contributor.
            // Once submitted/reviewed/approved/published/archived, editorial control applies.
            return $user->hasPermission('article.update_own_draft')
                && (int) $article->author_id === (int) $user->id
                && (string) $article->status === 'draft';
        });

        Gate::define('article.delete', function (User $user, Article $article) {
            if ($user->hasPermission('article.delete')) {
                return true;
            }

            // Permission name is explicit: only own draft may be deleted by contributor.
            // After editorial submission/lock, deletion requires editorial delete permission.
            return $user->hasPermission('article.delete_own_draft')
                && (int) $article->author_id === (int) $user->id
                && (string) $article->status === 'draft';
        });

        Gate::define('article.publish', function (User $user, ?Article $article = null) {
            if (!$user->hasPermission('editorial.publish') || !$user->hasPermission('editorial.approve')) {
                return false;
            }

            // Separation of duties: no self-approval/publish.
            if ($article && (int) $article->author_id === (int) $user->id) {
                return false;
            }

            return true;
        });

        Gate::define('editorial.approve', function (User $user, ?Article $article = null) {
            if (!$user->hasPermission('editorial.approve')) {
                return false;
            }
            if ($article && (int) $article->author_id === (int) $user->id) {
                return false;
            }
            return true;
        });
    }
}
