<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;

class CohortArticleSchedule extends Model
{
    use Auditable;

    protected $fillable = ['cohort_id', 'comparison_article_id', 'release_at'];

    protected function casts(): array
    {
        return ['release_at' => 'datetime'];
    }
}
