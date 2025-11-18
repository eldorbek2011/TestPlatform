<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Result;

class ResultController extends Controller
{
	/**
	 * Display a listing of results
	 */
	public function index()
	{
		try {
			$results = Result::with('student', 'test')->orderBy('created_at', 'desc')->get();
			return response()->json($results);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch results: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Filter results
	 */
	public function filter(Request $request)
	{
		try {
			$query = Result::with('student', 'test');

			if ($request->has('date_from')) {
				$query->whereDate('created_at', '>=', $request->date_from);
			}

			if ($request->has('date_to')) {
				$query->whereDate('created_at', '<=', $request->date_to);
			}

			if ($request->has('test_id')) {
				$query->where('test_id', $request->test_id);
			}

			$results = $query->orderBy('created_at', 'desc')->get();
			return response()->json($results);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to filter results: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Display the specified result
	 */
	public function show(Result $result)
	{
		try {
			$result->load('student', 'test', 'test.sections');
			return response()->json($result);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch result: ' . $e->getMessage()], 500);
		}
	}
}
