<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class JobListing extends Model implements Auditable
{
     use \OwenIt\Auditing\Auditable, SoftDeletes;

    protected $fillable = [
        'id', 'title', 'company_name','description', 'requirements', 'salary_range', 'location', 'is_active', 'image_path'
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected $casts = [
        'requirements' => 'array',
        'is_active' => 'boolean'
    ];

}
