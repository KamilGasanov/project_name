<?php

namespace App\Labs\ArticleCache;

use App\Models\Article;
use Illuminate\Cache\Repository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ArticleCache
{
    private const PER_PAGE = 5;

    private const PAGE_TTL = 600;

    public function paginate(int $page): LengthAwarePaginator
    {
        $cache = Cache::store('articles');

        return $cache->lock('articles', 30)->block(10, function () use ($cache, $page) {
            $total = $cache->rememberForever('articles.total', fn () => Article::count());
            $articles = $page <= $this->pageCount($total)
                ? $cache->remember('articles.page.'.$page, self::PAGE_TTL, fn () => Article::query()
                    ->withCount('approvedComments as comments_count')
                    ->latest('published_at')->orderByDesc('id')
                    ->forPage($page, self::PER_PAGE)->get())
                : collect();

            return new LengthAwarePaginator($articles, $total, self::PER_PAGE, $page, [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
            ]);
        });
    }

    public function find(string $id): Article
    {
        $cache = Cache::store('articles');

        return $cache->lock('articles', 30)->block(10, fn () => $cache->rememberForever(
            'articles.show.'.$id,
            fn () => Article::with(['approvedComments' => fn ($comments) => $comments
                ->with('user:id,name')->latest('id')])->findOrFail($id),
        ));
    }

    public function forgetPages(): void
    {
        $cache = Cache::store('articles');

        $cache->lock('articles', 30)->block(10, fn () => $this->clearPages($cache));
    }

    public function forgetComments(int $articleId): void
    {
        $cache = Cache::store('articles');

        $cache->lock('articles', 30)->block(10, function () use ($cache, $articleId) {
            $cache->forget('articles.show.'.$articleId);
            $this->clearPages($cache);
        });
    }

    public function flush(): void
    {
        $cache = Cache::store('articles');

        $cache->lock('articles', 30)->block(10, fn () => $cache->flush());
    }

    private function clearPages(Repository $cache): void
    {
        $lastPage = $this->pageCount($cache->get('articles.total', 0));

        for ($page = 1; $page <= $lastPage; $page++) {
            $cache->forget('articles.page.'.$page);
        }

        $cache->forget('articles.total');
    }

    private function pageCount(int $total): int
    {
        return (int) ceil($total / self::PER_PAGE);
    }
}
