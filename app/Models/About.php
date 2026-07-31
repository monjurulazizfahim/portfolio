<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'profile_photo',
        'resume',
        'short_bio',
        'hero_description',
        'about',
        'email',
        'phone',
        'address',
        'github',
        'linkedin',
        'facebook',
        'youtube',
        'website',
    ];
}