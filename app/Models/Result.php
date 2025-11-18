<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
	use HasFactory;

	protected $fillable = [
		'student_id',
		'test_id',
		'started_at',
		'submitted_at',
		'answers',
		'score_details',
		'feedback'
	];

	protected $casts = [
		'started_at' => 'datetime',
		'submitted_at' => 'datetime',
		'answers' => 'array',
		'score_details' => 'array',
		'feedback' => 'array'
	];

	public function student()
	{
		return $this->belongsTo(Student::class);
	}

	public function test()
	{
		return $this->belongsTo(Test::class);
	}
}
