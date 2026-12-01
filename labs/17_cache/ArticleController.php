<?php

namespace App\Labs\ArticleCache;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(ArticleCache $cache, Request $request): View
    {
        return view('lab10::index', [
            'section' => $request->routeIs('lab18.*') ? 'lab18' : 'lab17',
            'articles' => $cache->paginate(LengthAwarePaginator::resolveCurrentPage()),
        ]);
    }

    public function show(ArticleCache $cache, Request $request, string $article): View
    {
        $article = $cache->find($article);

        return view('lab17::show', [
            'section' => $request->routeIs('lab18.*') ? 'lab18' : 'lab17',
            'article' => $article,
            'comments' => $article->approvedComments,
            'comment' => new Comment(),
        ]);
    }
}
