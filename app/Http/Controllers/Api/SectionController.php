<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Section;

class SectionController extends Controller
{
	/**
	 * Display a listing of sections
	 */
	public function index()
	{
		try {
			$sections = Section::all();
			return response()->json($sections);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch sections: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Store a newly created section
	 */
	public function store(Request $request)
	{
		try {
			$request->validate([
				'test_id' => 'required|exists:tests,id',
				'name' => 'required|string|max:255',
				'description' => 'nullable|string'
			]);

			$section = Section::create($request->all());
			return response()->json($section, 201);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to create section: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Display the specified section
	 */
	public function show(Section $section)
	{
		try {
			return response()->json($section);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to fetch section: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Update the specified section
	 */
	public function update(Request $request, Section $section)
	{
		try {
			$request->validate([
				'test_id' => 'sometimes|required|exists:tests,id',
				'name' => 'sometimes|required|string|max:255',
				'description' => 'nullable|string'
			]);

			$section->update($request->all());
			return response()->json($section);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to update section: ' . $e->getMessage()], 500);
		}
	}

	/**
	 * Remove the specified section
	 */
	public function destroy(Section $section)
	{
		try {
			$section->delete();
			return response()->json(null, 204);
		} catch (\Exception $e) {
			return response()->json(['error' => 'Failed to delete section: ' . $e->getMessage()], 500);
		}
	}
}
