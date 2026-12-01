<?php

namespace App\Http\Controllers;

use App\Labs\ArticleCache\ArticleCache;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function articles(): View
    {
        return view('lab8::index', [
            'section' => $this->section(),
            'articles' => Article::withCount('approvedComments as comments_count')->latest('published_at')->orderByDesc('id')->get(),
        ]);
    }

    public function index(Article $article): View
    {
        return view('lab8::article', [
            'section' => $this->section(),
            'article' => $article,
            'comments' => $article->approvedComments()->with('user')->latest('id')->get(),
            'comment' => new Comment(),
        ]);
    }

    public function store(Request $request, Article $article): RedirectResponse
    {
        $this->authorize('comment', $article);

        $user = $request->user();
        $comment = $article->comments()->make($this->validatedComment($request));
        $comment->author = Str::limit($user->name, 100, '');
        $comment->user()->associate($user);
        $comment->save();

        return redirect()->route($this->section().'.articles.show', $article)
            ->with('status', 'Комментарий ожидает модерации.');
    }

    public function edit(Article $article, Comment $comment): View
    {
        $this->authorize('manage-comment', $comment);

        return view('lab8::edit', ['section' => $this->section(), 'article' => $article, 'comment' => $comment]);
    }

    public function update(Request $request, Article $article, Comment $comment, ArticleCache $cache): RedirectResponse
    {
        $this->authorize('manage-comment', $comment);

        $data = $this->validatedComment($request);
        $status = 'Комментарий остался без изменений.';
        if ($comment->body !== $data['body']) {
            Comment::whereKey($comment->getKey())->update([
                'body' => $data['body'],
                'moderation_status' => Comment::PENDING,
            ]);
            $cache->forgetComments($article->getKey());
            $status = 'Комментарий обновлён и ожидает модерации.';
        }

        return redirect()->route($this->section().'.articles.show', $article)->with('status', $status);
    }

    public function destroy(Article $article, Comment $comment, ArticleCache $cache): RedirectResponse
    {
        $this->authorize('manage-comment', $comment);

        $comment->delete();
        $cache->forgetComments($article->getKey());

        return redirect()->route($this->section().'.articles.show', $article)->with('status', 'Комментарий удалён.');
    }

    private function validatedComment(Request $request): array
    {
        return $request->validate([
            'body' => ['required', 'string', 'max:3000'],
        ], [
            'body.required' => 'Введите комментарий.',
            'body.string' => 'Комментарий должен быть текстом.',
            'body.max' => 'Комментарий должен содержать не более 3000 символов.',
        ]);
    }

    private function section(): string
    {
        return match (true) {
            request()->routeIs('lab18.*') => 'lab18',
            request()->routeIs('lab17.*') => 'lab17',
            request()->routeIs('lab13.*') => 'lab13',
            request()->routeIs('lab11.*') => 'lab11',
            default => 'lab8',
        };
    }
}
