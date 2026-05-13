<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    /** @use HasFactory<\Database\Factories\PhotoFactory> */
    use HasFactory;

    protected $fillable = ['post_id', 'path', 'is_primary', 'sort_order'];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
