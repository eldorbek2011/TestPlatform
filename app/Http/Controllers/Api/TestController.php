<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Test;
use App\Models\Section;
use App\Models\Question;
use App\Models\Student;
use App\Models\Result;

class TestController extends Controller
{
	/**
	 * Display a listing of tests (Admin)
	 */
	public function index()
	{
		try {
			$tests = Test::with('sections')->get();
			return response()->json($tests);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch tests: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Store a newly created test (Admin)
	 */
	public function store(Request $request)
	{
		try {
			$request->validate([
				'title' => 'required|string|max:255',
				'description' => 'nullable|string',
				'duration' => 'nullable|integer',
				'status' => 'required|in:draft,published,closed'
			]);

			$test = Test::create($request->all());

			// Generate unique access token
			$token = md5(uniqid(rand(), true));
			$test->update(['access_token' => $token]);

			return response()->json($test, 201);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to create test: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Display the specified test
	 */
	public function show(Test $test)
	{
		try {
			$test->load('sections.questions.options');
			return response()->json($test);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch test: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Update the specified test (Admin)
	 */
	public function update(Request $request, Test $test)
	{
		try {
			$request->validate([
				'title' => 'sometimes|required|string|max:255',
				'description' => 'nullable|string',
				'duration' => 'nullable|integer',
				'status' => 'sometimes|required|in:draft,published,closed'
			]);

			$test->update($request->all());
			return response()->json($test);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to update test: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Remove the specified test (Admin)
	 */
	public function destroy(Test $test)
	{
		try {
			$test->delete();
			return response()->json(null, 204);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to delete test: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Access test via token (Student)
	 */
	public function access($token)
	{
		try {
			$test = Test::where('access_token', $token)->firstOrFail();

			if ($test->status !== 'published') {
				return response()->json(['message' => 'Test is not available'], 403);
			}

			// Load test with sections and randomly selected questions
			$test->load('sections');

			foreach ($test->sections as $section) {
				// Get 10 random questions for each section
				$section->setRelation(
					'questions',
					$section->questions()->inRandomOrder()->limit(10)->get()
				);

				// Load options for each question
				foreach ($section->questions as $question) {
					$question->load('options');
				}
			}

			return response()->json($test);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to access test: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Start test (Student registration)
	 */
	public function start(Request $request, Test $test)
	{
		try {
			$request->validate([
				'name' => 'required|string|max:255',
				'surname' => 'required|string|max:255'
			]);

			// Create student record
			$student = Student::create([
				'name' => $request->name,
				'surname' => $request->surname,
				'test_id' => $test->id
			]);

			// Create result record
			$result = Result::create([
				'student_id' => $student->id,
				'test_id' => $test->id,
				'started_at' => now()
			]);

			return response()->json([
				'student' => $student,
				'result' => $result,
				'message' => 'Test started successfully'
			]);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to start test: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Submit test answers (Student)
	 */
	public function submit(Request $request, Test $test)
	{
		try {
			$request->validate([
				'student_id' => 'required|exists:students,id',
				'answers' => 'required|array'
			]);

			// Update result with submission time
			$result = Result::where('student_id', $request->student_id)
				->where('test_id', $test->id)
				->first();

			if (!$result) {
				return response()->json(['message' => 'Result not found'], 404);
			}

			$result->update([
				'submitted_at' => now(),
				'answers' => $request->answers
			]);

			// Send to queue for processing (RabbitMQ integration would go here)
			// dispatch(new ProcessTestResults($result));

			return response()->json([
				'result' => $result,
				'message' => 'Test submitted successfully'
			]);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to submit test: ' . $e->getMessage()], 500);
		}
	}
}
