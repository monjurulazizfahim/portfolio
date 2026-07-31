<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = [
        'company_name',
        'job_title',
        'location',
        'start_date',
        'end_date',
        'is_current',
        'description',
        'sort_order',
        'is_active',
    ];
}