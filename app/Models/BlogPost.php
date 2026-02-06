<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    //
    protected $fillable = [
        'title_en',
        'title_er',
        'content_en',
        'content_er',
        'image',
    ];
}
