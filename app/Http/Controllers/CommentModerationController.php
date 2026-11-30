<?php

namespace App\Http\Controllers;

use App\Labs\ArticleCache\ArticleCache;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommentModerationController extends Controller
{
    public function index(): View
    {
        return view('lab13::queue', [
            'comments' => Comment::with(['article', 'user'])
                ->where('moderation_status', Comment::PENDING)
                ->oldest('id')
                ->get(),
        ]);
    }

    public function update(Request $request, Comment $comment, ArticleCache $cache): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Comment::APPROVED, Comment::REJECTED])],
            'body_hash' => ['required', 'string', 'size:64'],
        ]);

        $changed = hash_equals(hash('sha256', $comment->body), $data['body_hash'])
            && Comment::whereKey($comment->getKey())
                ->where('moderation_status', Comment::PENDING)
                ->where('body', $comment->body)
                ->update(['moderation_status' => $data['status']]);

        if ($changed && $data['status'] === Comment::APPROVED) {
            $cache->forgetComments($comment->article_id);
        }

        $message = match (true) {
            ! $changed => 'Комментарий уже обработан или изменён. Проверьте очередь ещё раз.',
            $data['status'] === Comment::APPROVED => 'Комментарий одобрен.',
            default => 'Комментарий отклонён.',
        };

        return redirect()->route('lab13.queue')->with('status', $message);
    }
}
