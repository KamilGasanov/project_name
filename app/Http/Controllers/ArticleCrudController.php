<?php

namespace App\Http\Controllers;

use App\Actions\PublishArticle;
use App\Http\Requests\ArticleInput;
use App\Labs\ArticleCache\ArticleCache;
use App\Mail\ArticlePublished;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Resend\Laravel\Exceptions\ApiKeyIsMissing;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ArticleCrudController extends Controller
{
    public function index(): View
    {
        return view('lab7::index', [
            'articles' => Article::latest('published_at')->orderByDesc('id')->paginate(5),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Article::class);

        return view('lab7::form', ['article' => new Article()]);
    }

    public function store(Request $request, PublishArticle $publisher): RedirectResponse
    {
        $this->authorize('create', Article::class);

        $data = ArticleInput::validate($request);
        $section = $this->section($request);
        $recipient = $publisher->moderatorEmail();
        $queuedMail = in_array($section, ['lab14', 'lab15', 'lab16', 'lab17', 'lab18'], true) && $recipient;
        $article = $publisher->publish($data, $request->user(), $section.'.articles.show', $queuedMail ? $recipient : null);

        if ($queuedMail) {
            $status = 'Статья создана. Письмо добавлено в очередь.';
        } elseif ($recipient) {
            $status = 'Статья создана.';
            try {
                Mail::to($recipient)->send(new ArticlePublished($article));
            } catch (TransportExceptionInterface | ApiKeyIsMissing $exception) {
                report($exception);
                $status = 'Статья создана. Отправить письмо модератору не удалось.';
            }
        } else {
            $status = 'Статья создана. Адрес модератора не настроен.';
        }

        return redirect()->route($section.'.articles.show', $article)->with('status', $status);
    }

    public function show(Article $article): View
    {
        return view('lab7::show', compact('article'));
    }

    public function edit(Article $article): View
    {
        $this->authorize('update', $article);

        return view('lab7::form', compact('article'));
    }

    public function update(Request $request, Article $article, ArticleCache $cache): RedirectResponse
    {
        $this->authorize('update', $article);

        $article->update(ArticleInput::validate($request));
        $cache->flush();

        $section = $this->section($request);

        return redirect()->route($section.'.articles.show', $article)->with('status', 'Статья обновлена.');
    }

    public function destroy(Request $request, Article $article, ArticleCache $cache): RedirectResponse
    {
        $this->authorize('delete', $article);

        $article->delete();
        $cache->flush();

        $section = $this->section($request);

        return redirect()->route($section.'.home')->with('status', 'Статья удалена.');
    }

    private function section(Request $request): string
    {
        return match (true) {
            $request->routeIs('lab18.*') => 'lab18',
            $request->routeIs('lab17.*') => 'lab17',
            $request->routeIs('lab16.*') => 'lab16',
            $request->routeIs('lab15.*') => 'lab15',
            $request->routeIs('lab14.*') => 'lab14',
            $request->routeIs('lab12.*') => 'lab12',
            default => 'lab7',
        };
    }
}
