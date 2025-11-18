<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Question;

class QuestionController extends Controller
{
	/**
	 * Display a listing of questions
	 */
	public function index()
	{
		try {
			$questions = Question::with('options')->get();
			return response()->json($questions);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch questions: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Store a newly created question
	 */
	public function store(Request $request)
	{
		try {
			$request->validate([
				'section_id' => 'required|exists:sections,id',
				'text' => 'required|string',
				'correct_option_id' => 'nullable|exists:options,id'
			]);

			$question = Question::create($request->all());
			return response()->json($question, 201);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to create question: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Display the specified question
	 */
	public function show(Question $question)
	{
		try {
			$question->load('options');
			return response()->json($question);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch question: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Update the specified question
	 */
	public function update(Request $request, Question $question)
	{
		try {
			$request->validate([
				'section_id' => 'sometimes|required|exists:sections,id',
				'text' => 'sometimes|required|string',
				'correct_option_id' => 'nullable|exists:options,id'
			]);

			$question->update($request->all());
			return response()->json($question);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to update question: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Remove the specified question
	 */
	public function destroy(Question $question)
	{
		try {
			$question->delete();
			return response()->json(null, 204);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to delete question: ' . $e->getMessage()], 500);
		}
	}
}
