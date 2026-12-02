<?php

namespace App\Http\Controllers\API;

use App\Actions\PublishArticle;
use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleInput;
use App\Labs\ArticleCache\ArticleCache;
use App\Models\Article;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ArticleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Article::withCount('approvedComments as comments_count')
            ->latest('published_at')->orderByDesc('id')->paginate(5));
    }

    public function show(Article $article): JsonResponse
    {
        $article->load(['approvedComments' => fn ($comments) => $comments->with('user:id,name')->latest('id')]);

        return response()->json(['data' => $article]);
    }

    public function store(Request $request, PublishArticle $publisher): JsonResponse
    {
        $this->authorize('create', Article::class);

        $article = $publisher->publish(
            ArticleInput::validate($request),
            $request->user(),
            'lab19.articles.show',
            $publisher->moderatorEmail(),
        );

        return response()->json(['data' => $article], 201)
            ->header('Location', route('lab19.articles.show', $article));
    }

    public function update(Request $request, Article $article, ArticleCache $cache): JsonResponse
    {
        $this->authorize('update', $article);

        $article->update(ArticleInput::validate($request, $request->isMethod('PATCH')));
        $cache->flush();

        return response()->json(['data' => $article]);
    }

    public function destroy(Article $article, ArticleCache $cache): Response
    {
        $this->authorize('delete', $article);

        $article->delete();
        $cache->flush();

        return response()->noContent();
    }
}
