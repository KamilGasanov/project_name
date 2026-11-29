<?php

namespace App\Http\Controllers;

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
            'articles' => Article::withCount('comments')->latest('published_at')->orderByDesc('id')->get(),
        ]);
    }

    public function index(Article $article): View
    {
        return view('lab8::article', [
            'section' => $this->section(),
            'article' => $article,
            'comments' => $article->comments()->with('user')->latest('id')->get(),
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

        return redirect()->route($this->section().'.articles.show', $article)->with('status', 'Комментарий добавлен.');
    }

    public function edit(Article $article, Comment $comment): View
    {
        $this->authorize('manage-comment', $comment);

        return view('lab8::edit', ['section' => $this->section(), 'article' => $article, 'comment' => $comment]);
    }

    public function update(Request $request, Article $article, Comment $comment): RedirectResponse
    {
        $this->authorize('manage-comment', $comment);

        $comment->update($this->validatedComment($request));

        return redirect()->route($this->section().'.articles.show', $article)->with('status', 'Комментарий обновлён.');
    }

    public function destroy(Article $article, Comment $comment): RedirectResponse
    {
        $this->authorize('manage-comment', $comment);

        $comment->delete();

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
        return request()->routeIs('lab11.*') ? 'lab11' : 'lab8';
    }
}
