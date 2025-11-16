<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'moonshine_user_id',
        'category_id',
        'slug',
        'image',
        'is_published'
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function moonshine_user() {
        return $this->belongsTo(User::class);
    }
}
