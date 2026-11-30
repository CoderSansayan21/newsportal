<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryItem extends Model
{
    protected $fillable = ['article_id', 'title', 'image', 'caption'];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
