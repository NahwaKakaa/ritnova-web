<?php

namespace App\Services;

use App\Models\ArticleRead;
use App\Models\ComparisonArticle;
use App\Models\User;
use Illuminate\Support\Collection;

/** Status empat artikel edukasi standar untuk satu peserta kelompok pembanding. */
class ComparisonEducation
{
    /**
     * @return Collection<int, array{article: ComparisonArticle, release_at: ?\Illuminate\Support\Carbon, released: bool, read: ?ArticleRead}>
     */
    public static function forUser(User $user): Collection
    {
        $reads = ArticleRead::where('user_id', $user->id)->get()->keyBy('comparison_article_id');

        return ComparisonArticle::orderBy('week')->get()->map(fn (ComparisonArticle $a) => [
            'article' => $a,
            'release_at' => $at = $a->releaseAtFor($user->cohort),
            'released' => $at !== null && now()->greaterThanOrEqualTo($at),
            'read' => $reads->get($a->id),
        ]);
    }
}
