<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'image',
        'description',
        'technology',
        'github',
        'live_link',
        'sort_order',
        'is_active',
    ];
}