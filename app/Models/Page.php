<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
	protected $table = 'pages';

	protected $fillable = ['slug','title','content','meta','is_active'];

	protected $casts = ['meta' => 'array','is_active' => 'boolean'];
}