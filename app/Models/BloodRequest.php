<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodRequest extends Model
{
    //
    protected $fillable = [
        'name',
        'contact',
        'blood_group',
        'location',
        'email',
        'message'
    ];
}
