<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = [
        'sr_no',
        'question',
        'answer',
        'is_active',
    ];

    protected $casts = [
        'sr_no' => 'integer',
        'is_active' => 'boolean',
    ];
}
