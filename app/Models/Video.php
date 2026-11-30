<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    protected $fillable = ['article_id', 'title', 'youtube_id'];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
