<?php

namespace App\Mail;

use App\Models\Article;
use Illuminate\Mail\Mailable;

class ArticlePublished extends Mailable
{
    public function __construct(public Article $article, public ?string $articleUrl = null)
    {
    }

    public function build(): self
    {
        return $this->subject('Новая статья на учебном сайте')
            ->view('lab12::mail.article-published');
    }
}
