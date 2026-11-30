<?php

namespace App\Labs\ArticleCache;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(ArticleCache $cache): View
    {
        return view('lab10::index', [
            'section' => 'lab17',
            'articles' => $cache->paginate(LengthAwarePaginator::resolveCurrentPage()),
        ]);
    }

    public function show(ArticleCache $cache, string $article): View
    {
        $article = $cache->find($article);

        return view('lab17::show', [
            'section' => 'lab17',
            'article' => $article,
            'comments' => $article->approvedComments,
            'comment' => new Comment(),
        ]);
    }
}
