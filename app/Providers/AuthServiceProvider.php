<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Comment;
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
            $subject = $arguments[0] ?? null;
            $isArticleAction = ($subject === Article::class || $subject instanceof Article)
                && in_array($ability, ['create', 'update', 'delete', 'comment'], true);

            $isCommentAction = $ability === 'manage-comment' && $subject instanceof Comment;

            if (($isArticleAction || $isCommentAction) && $user->role?->code === Role::MODERATOR) {
                return true;
            }

            return null;
        });

        Gate::define('manage-comment', function (?User $user, Comment $comment): Response {
            return $user !== null && $comment->user_id !== null && (int) $comment->user_id === (int) $user->getKey()
                ? Response::allow()
                : Response::deny('Редактировать и удалять комментарий может его автор или модератор.');
        });

        Gate::define('review-comments', fn (?User $user): Response => $user?->role?->code === Role::MODERATOR
            ? Response::allow()
            : Response::deny('Очередь модерации доступна только модератору.'));
    }
}
