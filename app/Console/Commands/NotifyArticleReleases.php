<?php

namespace App\Console\Commands;

use App\Models\Cohort;
use App\Models\ComparisonArticle;
use App\Models\User;
use App\Notifications\ArticleReleased;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

/** Dijalankan scheduler setiap menit: kirim notifikasi web saat artikel pembanding terbit. */
class NotifyArticleReleases extends Command
{
    protected $signature = 'ritnova:notify-articles';

    protected $description = 'Kirim notifikasi web untuk artikel kelompok pembanding yang baru terbit';

    public function handle(): int
    {
        $articles = ComparisonArticle::orderBy('week')->get();

        foreach (Cohort::whereNotNull('starts_on')->get() as $cohort) {
            foreach ($articles as $article) {
                $at = $article->releaseAtFor($cohort);
                if ($at === null || $at->isFuture() || $at->lt(now()->subDay())) {
                    continue;
                }
                // Hanya sekali per kohort per artikel.
                if (! Cache::add("article-notified:{$cohort->id}:{$article->id}", true, now()->addDays(2))) {
                    continue;
                }
                User::where('cohort_id', $cohort->id)
                    ->where('role', User::ROLE_PARTICIPANT)
                    ->where('study_group', User::GROUP_COMPARISON)
                    ->where('status', 'active')
                    ->each(fn (User $user) => $user->notify(new ArticleReleased($article)));
                $this->info("Notifikasi artikel minggu {$article->week} untuk {$cohort->name} terkirim.");
            }
        }

        return self::SUCCESS;
    }
}
