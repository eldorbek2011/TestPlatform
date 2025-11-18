<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
	use HasFactory;

	protected $fillable = [
		'test_id',
		'name',
		'description'
	];

	public function test()
	{
		return $this->belongsTo(Test::class);
	}

	public function questions()
	{
		return $this->hasMany(Question::class);
	}
}
