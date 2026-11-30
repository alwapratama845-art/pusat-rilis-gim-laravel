<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $primaryKey = 'id_category';

    protected $fillable = [
        'nama_category',
        'deskripsi',
    ];

    public function games(): HasMany
    {
        return $this->hasMany(Game::class, 'id_category', 'id_category');
    }
}
