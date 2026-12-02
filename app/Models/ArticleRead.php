<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Log akses satu peserta pada satu artikel pembanding. */
class ArticleRead extends Model
{
    protected $fillable = ['user_id', 'comparison_article_id', 'version_opened', 'first_opened_at', 'last_opened_at', 'open_count', 'active_seconds', 'completed_at', 'completed_version'];

    protected function casts(): array
    {
        return ['first_opened_at' => 'datetime', 'last_opened_at' => 'datetime', 'completed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(ComparisonArticle::class, 'comparison_article_id');
    }

    public function durationLabel(): string
    {
        $m = intdiv($this->active_seconds, 60);
        $s = $this->active_seconds % 60;

        return $m > 0 ? "$m mnt $s dtk" : "$s dtk";
    }
}
