<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobRequest extends Model
{
    //
    protected $fillable = [
        'name',
        'email',
        'phone',
        'job_title',
        'message',
        'cv',
        'status'
    ];
}
