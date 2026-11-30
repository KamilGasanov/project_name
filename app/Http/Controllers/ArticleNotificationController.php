<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Notifications\ArticleCreatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ArticleNotificationController extends Controller
{
    public function readAll(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications()
            ->where('type', ArticleCreatedNotification::class)
            ->update(['read_at' => now()]);

        return back();
    }

    public function open(Request $request, string $notification): RedirectResponse
    {
        $notice = $request->user()->notifications()
            ->where('type', ArticleCreatedNotification::class)
            ->findOrFail($notification);

        $notice->markAsRead();
        $article = Article::find($notice->data['article_id']);

        if ($article === null) {
            return redirect()->route('lab16.home')->with('status', 'Эта статья уже удалена.');
        }

        return redirect()->route('lab16.articles.show', $article);
    }
}
