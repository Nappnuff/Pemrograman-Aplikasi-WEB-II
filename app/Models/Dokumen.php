<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumens';

    protected $fillable = [
        'name',
        'description',
        'is_required'
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];
}
