<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComparisonArticleVersion extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['comparison_article_id', 'version', 'title', 'body', 'edited_by'];
}
