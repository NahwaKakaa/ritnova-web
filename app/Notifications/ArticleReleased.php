<?php

namespace App\Notifications;

use App\Models\ComparisonArticle;
use Illuminate\Notifications\Notification;

/** Notifikasi di dalam website saat artikel edukasi kelompok pembanding terbit. */
class ArticleReleased extends Notification
{
    public function __construct(public ComparisonArticle $article) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Artikel edukasi minggu '.$this->article->week.' sudah terbit: '.$this->article->title.'.',
            'url' => route('education.show', $this->article, false),
        ];
    }
}
