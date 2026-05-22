<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StageRequest extends Model
{
    //
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'cv'
    ];
}
