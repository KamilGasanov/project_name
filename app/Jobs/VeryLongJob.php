<?php

namespace App\Jobs;

use App\Mail\ArticlePublished;
use App\Models\Article;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class VeryLongJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 30;

    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public Article $article,
        public string $recipient,
        public string $articleUrl,
    ) {
    }

    public function handle(): void
    {
        Mail::to($this->recipient)->send(new ArticlePublished($this->article, $this->articleUrl));
    }
}
