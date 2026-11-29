<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Policies\ArticlePolicy;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Article::class => ArticlePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability, array $arguments): ?bool {
            $article = $arguments[0] ?? null;
            $isArticleAction = ($article === Article::class || $article instanceof Article)
                && in_array($ability, ['create', 'update', 'delete', 'comment'], true);

            if (($isArticleAction || $ability === 'moderate-comments') && $user->role?->code === Role::MODERATOR) {
                return true;
            }

            return null;
        });

        Gate::define('moderate-comments', fn (?User $user) =>
            Response::deny('Редактировать и удалять комментарии может только модератор.'));
    }
}
