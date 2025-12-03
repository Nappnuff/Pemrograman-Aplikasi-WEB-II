<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
	protected $table = 'menu_items';

	protected $fillable = [
		'title',
		'url',
		'position',
		'sort_order',
		'is_active',
	];

	protected $casts = [
		'is_active' => 'boolean',
	];
}
