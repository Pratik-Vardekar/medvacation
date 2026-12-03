<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerPage extends Model
{
    protected $fillable = [
        'hero_title',
        'section_label',
        'section_title',
        'section_description',
        'benefits_label',
        'benefits_title',
        'apply_email',
    ];
}
