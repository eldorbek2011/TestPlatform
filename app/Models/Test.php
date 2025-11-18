<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
	use HasFactory;

	protected $fillable = [
		'title',
		'description',
		'duration',
		'access_token',
		'status'
	];

	protected $casts = [
		'duration' => 'integer'
	];

	// Make sure the model can be created properly
	protected static function booted()
	{
		static::creating(function ($test) {
			if (empty($test->access_token)) {
				$test->access_token = md5(uniqid(rand(), true));
			}
		});
	}

	public function sections()
	{
		return $this->hasMany(Section::class);
	}

	public function students()
	{
		return $this->hasMany(Student::class);
	}

	public function results()
	{
		return $this->hasMany(Result::class);
	}
}
