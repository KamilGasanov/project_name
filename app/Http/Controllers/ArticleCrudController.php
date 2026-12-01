<?php

namespace App\Http\Controllers;

use App\Events\NewArticleEvent;
use App\Jobs\VeryLongJob;
use App\Labs\ArticleCache\ArticleCache;
use App\Mail\ArticlePublished;
use App\Models\Article;
use App\Models\Role;
use App\Models\User;
use App\Notifications\ArticleCreatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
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

    public function store(Request $request, ArticleCache $cache): RedirectResponse
    {
        $this->authorize('create', Article::class);

        $data = $this->validatedArticle($request);
        $section = $this->section($request);
        $recipient = config('mail.moderator_address')
            ?: Role::where('code', Role::MODERATOR)->first()?->users()->oldest('id')->value('email');

        $queuedMail = in_array($section, ['lab14', 'lab15', 'lab16', 'lab17', 'lab18'], true) && $recipient;
        $publisherId = $request->user()->getKey();
        $article = DB::transaction(function () use ($data, $recipient, $queuedMail, $section, $publisherId): Article {
            $article = Article::create($data);

            User::where('id', '!=', $publisherId)
                ->whereHas('role', fn ($roles) => $roles->where('code', Role::READER))
                ->chunkById(100, fn ($readers) => Notification::send($readers, new ArticleCreatedNotification($article)));

            $driver = config('broadcasting.default');
            $pusher = config('broadcasting.connections.pusher');
            if ($driver === 'log' || ($driver === 'pusher' && filled($pusher['key'])
                && filled($pusher['secret']) && filled($pusher['app_id']))) {
                NewArticleEvent::dispatch($article->id, $article->title, route('lab15.articles.show', $article));
            }

            if ($queuedMail) {
                $url = route($section.'.articles.show', $article);
                Bus::dispatch((new VeryLongJob($article, $recipient, $url))->onConnection('database')->beforeCommit());
            }

            return $article;
        });

        $cache->forgetPages();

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

        $article->update($this->validatedArticle($request));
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

    private function validatedArticle(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'published_at' => ['required', 'date_format:Y-m-d'],
        ], [
            'title.required' => 'Введите заголовок.',
            'title.string' => 'Заголовок должен быть текстом.',
            'title.max' => 'Заголовок должен содержать не более 255 символов.',
            'body.required' => 'Введите текст статьи.',
            'body.string' => 'Содержимое статьи должно быть текстом.',
            'published_at.required' => 'Укажите дату публикации.',
            'published_at.date_format' => 'Укажите корректную дату публикации.',
        ]);
    }
}
