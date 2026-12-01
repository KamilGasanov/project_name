<?php

namespace App\Labs\Planning;

use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Resend\Laravel\Exceptions\ApiKeyIsMissing;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendDailyStatistics extends Command
{
    protected $signature = 'stats:send-daily';

    protected $description = 'Отправить модераторам статистику просмотров и комментариев за сегодня';

    public function handle(): int
    {
        $recipients = User::whereHas('role', fn ($query) => $query->where('code', Role::MODERATOR))
            ->where('email', '!=', config('auth.lab_moderator_email'))
            ->pluck('email')->push(config('mail.moderator_address'))->filter()->unique();

        if ($recipients->isEmpty()) {
            $this->warn('Нет адресов для отправки отчёта. Укажите MAIL_MODERATOR_ADDRESS.');

            return self::SUCCESS;
        }

        $start = today();
        $end = $start->copy()->addDay();
        $views = ArticleView::where('created_at', '>=', $start)->where('created_at', '<', $end)->count();
        $comments = Comment::where('created_at', '>=', $start)->where('created_at', '<', $end)->count();
        $date = $start->format('d.m.Y');

        $sent = 0;
        foreach ($recipients as $recipient) {
            try {
                Mail::to($recipient)->send(new DailyStatistics($date, $views, $comments));
                $sent++;
            } catch (TransportExceptionInterface | ApiKeyIsMissing $exception) {
                report($exception);
            }
        }

        $this->line("$date — просмотров $views, новых комментариев $comments. Отчёт обработан для адресов: $sent из {$recipients->count()}.");

        return $sent === $recipients->count() ? self::SUCCESS : self::FAILURE;
    }
}
