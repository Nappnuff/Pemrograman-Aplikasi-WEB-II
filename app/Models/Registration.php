<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
	protected $table = 'registrations';

	protected $fillable = [
		'full_name',
		'birth_place',
		'birth_date',
		'email',
		'phone',
		'school_origin',
		'address',
		'status',
		'attachments',
	];

	protected $casts = [
		'birth_date' => 'date',
		'attachments' => 'array',
	];
}
