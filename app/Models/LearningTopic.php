<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearningTopic extends Model
{
    protected $fillable = [
        'category',
        'title',
        'slug',
        'content',
        'order',
        'category_order',
    ];
}
