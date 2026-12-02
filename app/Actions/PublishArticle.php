<?php

namespace App\Actions;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Labs\ArticleCache\ArticleCache;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Notifications\ArticleCreatedNotification;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class PublishArticle
{
    public function __construct(private ArticleCache $cache)
    {
    }

    public function moderatorEmail(): ?string
    {
        return config('mail.moderator_address')
            ?: Role::where('code', Role::MODERATOR)->first()?->users()->oldest('id')->value('email');
    }

    public function publish(array $data, User $publisher, string $showRoute, ?string $queuedMailRecipient): Article
    {
        $article = DB::transaction(function () use ($data, $publisher, $showRoute, $queuedMailRecipient): Article {
            $article = Article::create($data);

            User::where('id', '!=', $publisher->getKey())
                ->whereHas('role', fn ($roles) => $roles->where('code', Role::READER))
                ->chunkById(100, fn ($readers) => Notification::send($readers, new ArticleCreatedNotification($article)));

            $driver = config('broadcasting.default');
            $pusher = config('broadcasting.connections.pusher');
            if ($driver === 'log' || ($driver === 'pusher' && filled($pusher['key'])
                && filled($pusher['secret']) && filled($pusher['app_id']))) {
                NewArticleEvent::dispatch($article->id, $article->title, route('lab15.articles.show', $article));
            }

            if ($queuedMailRecipient !== null) {
                $url = route($showRoute, $article);
                Bus::dispatch((new VeryLongJob($article, $queuedMailRecipient, $url))->onConnection('database')->beforeCommit());
            }

            return $article;
        });

        $this->cache->forgetPages();

        return $article;
    }
}
