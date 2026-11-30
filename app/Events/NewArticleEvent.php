<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;

class NewArticleEvent implements ShouldBroadcast
{
    use Dispatchable;

    public string $connection = 'database';

    public function __construct(
        private int $articleId,
        private string $title,
        private string $url,
    ) {
    }

    public function broadcastOn(): Channel
    {
        return new Channel('articles');
    }

    public function broadcastAs(): string
    {
        return 'article.published';
    }

    public function broadcastWith(): array
    {
        return [
            'article' => [
                'id' => $this->articleId,
                'title' => $this->title,
                'url' => $this->url,
            ],
        ];
    }
}
