<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $table = 'school_setting';

    protected $fillable = [
        'school_name',
        'logo',
        'email',
        'phone',
        'address',
        'about',
        'vision',
        'mission'
    ];
}
