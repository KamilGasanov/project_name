<?php

namespace App\Labs\Planning;

use Illuminate\Mail\Mailable;

class DailyStatistics extends Mailable
{
    public function __construct(
        public string $date,
        public int $articleViews,
        public int $newComments,
    ) {}

    public function build(): self
    {
        return $this->subject('Статистика сайта за '.$this->date)
            ->view('lab18::mail.daily-statistics');
    }
}
