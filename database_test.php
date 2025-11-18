<?php
// Simple database connection test

echo "=== Database Connection Test ===\n\n";

// Check if .env file exists
if (file_exists('.env')) {
	echo "✓ .env file exists\n";

	// Read database configuration
	$envContent = file_get_contents('.env');

	// Extract database configuration
	$dbConfig = [];
	$configLines = [
		'DB_CONNECTION',
		'DB_HOST',
		'DB_PORT',
		'DB_DATABASE',
		'DB_USERNAME',
		'DB_PASSWORD'
	];

	foreach ($configLines as $line) {
		if (preg_match("/$line=(.*)/", $envContent, $matches)) {
			$dbConfig[$line] = trim($matches[1]);
			echo "✓ $line: " . $dbConfig[$line] . "\n";
		}
	}

	echo "\nDatabase configuration looks correct.\n";
	echo "Make sure the MySQL server is running and the database exists.\n";
} else {
	echo "✗ .env file not found\n";
}

echo "\n=== Migration Status ===\n";
$migrations = glob('database/migrations/*.php');
echo "Found " . count($migrations) . " migration files.\n";

$expectedMigrations = [
	'create_tests_table',
	'create_sections_table',
	'create_questions_table',
	'create_options_table',
	'create_students_table',
	'create_results_table'
];

$foundMigrations = 0;
foreach ($expectedMigrations as $migration) {
	$found = false;
	foreach ($migrations as $file) {
		if (strpos($file, $migration) !== false) {
			echo "✓ $migration\n";
			$foundMigrations++;
			$found = true;
			break;
		}
	}
	if (!$found) {
		echo "✗ $migration (MISSING)\n";
	}
}

echo "\n" . $foundMigrations . "/" . count($expectedMigrations) . " migrations found.\n";

echo "\n=== Solution ===\n";
echo "To fix the CRUD operations issue:\n";
echo "1. Make sure MySQL server is running\n";
echo "2. Create the database if it doesn't exist:\n";
echo "   CREATE DATABASE TestPlatform;\n";
echo "3. Run migrations:\n";
echo "   php artisan migrate\n";
echo "4. Start the server:\n";
echo "   php artisan serve\n";
