<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    protected $table = 'developers';

    protected $fillable = [
        'name',
        'role',
        'bio',
        'photo_path',
        'contact',
    ];

    protected $casts = [
        'contact' => 'array',
    ];

    /**
     * Accessor untuk email dari contact
     */
    public function getEmailAttribute()
    {
        return $this->contact['email'] ?? null;
    }

    /**
     * Accessor untuk phone dari contact
     */
    public function getPhoneAttribute()
    {
        return $this->contact['phone'] ?? null;
    }
}
