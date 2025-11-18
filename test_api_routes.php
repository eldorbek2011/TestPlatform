<?php
// Test to verify API routes are properly configured

echo "=== Testing API Routes Configuration ===\n\n";

// Check if API routes file exists
if (file_exists('routes/api.php')) {
	echo "✓ API routes file exists\n";

	// Read the file content
	$content = file_get_contents('routes/api.php');

	// Check for key components
	$checks = [
		'TestController' => 'TestController routes',
		'SectionController' => 'SectionController routes',
		'QuestionController' => 'QuestionController routes',
		'ResultController' => 'ResultController routes',
		'UserController' => 'UserController routes',
		'Route::apiResource' => 'API resource routes',
		'Route::get' => 'GET routes',
		'Route::post' => 'POST routes',
		'Route::prefix' => 'Route prefixes'
	];

	foreach ($checks as $search => $description) {
		if (strpos($content, $search) !== false) {
			echo "✓ $description\n";
		} else {
			echo "✗ $description\n";
		}
	}

	echo "\nAPI routes file content preview:\n";
	echo substr($content, 0, 500) . "...\n";
} else {
	echo "✗ API routes file NOT found\n";
}

// Check if bootstrap configuration includes API routes
if (file_exists('bootstrap/app.php')) {
	echo "\n✓ Bootstrap app file exists\n";

	$bootstrapContent = file_get_contents('bootstrap/app.php');
	if (strpos($bootstrapContent, "api: __DIR__.'/../routes/api.php'") !== false) {
		echo "✓ Bootstrap configured to load API routes\n";
	} else {
		echo "✗ Bootstrap NOT configured to load API routes\n";
	}
} else {
	echo "\n✗ Bootstrap app file NOT found\n";
}

echo "\n=== Test Complete ===\n";
echo "If all checks pass, the API routes should be available when the server runs.\n";
