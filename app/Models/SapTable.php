<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SapTable extends Model
{
    protected $fillable = [
        'table_name',
        'description',
        'key_fields',
        'important_fields',
        'relations',
        'sample_query',
        'business_purpose',
    ];
}
