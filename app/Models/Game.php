<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    protected $primaryKey = 'id_game';

    protected $fillable = [
        'id_category',
        'nama_game',
        'deskripsi',
        'cover',
        'link_itchio',
        'link_github',
        'rating',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'id_category',
            'id_category'
        );
    }
}