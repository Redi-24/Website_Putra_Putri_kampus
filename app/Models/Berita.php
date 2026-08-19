<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'thumbnail',
        'content',
        'status'
    ];
}
