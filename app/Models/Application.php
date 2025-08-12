<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Application extends Model implements Auditable
{
     use \OwenIt\Auditing\Auditable, SoftDeletes;

    protected $fillable = [
        'id', 'job_listing_id', 'user_id', 'cover_letter', 'cv_path', 'status'
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
