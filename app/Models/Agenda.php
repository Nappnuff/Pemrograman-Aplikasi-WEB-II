<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
	protected $table = 'agendas';

	protected $fillable = [
		'title',
		'description',
		'event_date',
		'photos',
		'is_public',
	];

	protected $casts = [
		'photos' => 'array',
		'event_date' => 'datetime',
		'is_public' => 'boolean',
	];
}
