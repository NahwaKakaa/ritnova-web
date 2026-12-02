<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Artikel edukasi kesehatan tidur standar untuk kelompok pembanding (4 artikel, rilis tiap Senin). */
class ComparisonArticle extends Model
{
    use Auditable;

    public const RELEASE_TIME = '19:00';

    protected $fillable = ['week', 'title', 'body', 'read_estimate', 'version'];

    public function versions(): HasMany
    {
        return $this->hasMany(ComparisonArticleVersion::class)->orderByDesc('version');
    }

    public function reads(): HasMany
    {
        return $this->hasMany(ArticleRead::class);
    }

    public function isReady(): bool
    {
        return trim((string) $this->body) !== '';
    }

    /** Isi artikel sebagai HTML aman: markdown sederhana, HTML mentah tidak diizinkan. */
    public function html(): string
    {
        return Str::markdown((string) $this->body, ['html_input' => 'escape', 'allow_unsafe_links' => false]);
    }

    /** Senin minggu ke-n program pukul 19.00 waktu kohort. */
    public function defaultReleaseAt(Cohort $cohort): ?Carbon
    {
        if ($cohort->starts_on === null) {
            return null;
        }
        [$h, $m] = explode(':', self::RELEASE_TIME);

        return Carbon::parse($cohort->starts_on->toDateString(), $cohort->timezone ?: config('app.timezone'))
            ->startOfWeek(Carbon::MONDAY)->addWeeks($this->week - 1)->setTime((int) $h, (int) $m);
    }

    public function releaseAtFor(?Cohort $cohort): ?Carbon
    {
        if ($cohort === null) {
            return null;
        }
        $row = CohortArticleSchedule::where('cohort_id', $cohort->id)->where('comparison_article_id', $this->id)->first();

        return $row?->release_at ?? $this->defaultReleaseAt($cohort);
    }

    public function isReleasedFor(?Cohort $cohort, ?Carbon $now = null): bool
    {
        $at = $this->releaseAtFor($cohort);

        return $at !== null && ($now ?? now())->greaterThanOrEqualTo($at);
    }
}
