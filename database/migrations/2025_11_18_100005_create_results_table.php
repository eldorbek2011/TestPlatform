<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('results', function (Blueprint $table) {
			$table->id();
			$table->foreignId('student_id')->constrained()->onDelete('cascade');
			$table->foreignId('test_id')->constrained()->onDelete('cascade');
			$table->timestamp('started_at')->nullable();
			$table->timestamp('submitted_at')->nullable();
			$table->json('answers')->nullable();
			$table->json('score_details')->nullable();
			$table->json('feedback')->nullable();
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('results');
	}
};
