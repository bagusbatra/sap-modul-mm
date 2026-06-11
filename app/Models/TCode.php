<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TCode extends Model
{
    protected $fillable = [
        'code',
        'name',
        'module',
        'purpose',
        'related_tables',
        'flow',
        'tips',
        'common_error',
    ];
}
