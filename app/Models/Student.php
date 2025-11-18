<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
	use HasFactory;

	protected $fillable = [
		'name',
		'surname',
		'test_id'
	];

	public function test()
	{
		return $this->belongsTo(Test::class);
	}

	public function results()
	{
		return $this->hasMany(Result::class);
	}
}
