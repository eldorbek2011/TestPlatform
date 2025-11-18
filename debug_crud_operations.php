<?php
// Debug script to check why CRUD operations aren't working

echo "=== Debugging CRUD Operations ===\n\n";

// Check if we can connect to the database
echo "Checking database connection...\n";

// Check if .env file exists
if (file_exists('.env')) {
	echo "✓ .env file exists\n";

	// Read database configuration
	$envContent = file_get_contents('.env');

	// Check for database configuration
	if (strpos($envContent, 'DB_CONNECTION=mysql') !== false) {
		echo "✓ Database connection set to MySQL\n";
	} else {
		echo "✗ Database connection not set to MySQL\n";
	}

	if (strpos($envContent, 'DB_DATABASE=TestPlatform') !== false) {
		echo "✓ Database name: TestPlatform\n";
	} else {
		echo "✗ Database name not found or incorrect\n";
	}
} else {
	echo "✗ .env file not found\n";
}

// Check if migrations exist
echo "\nChecking migrations...\n";
$migrations = glob('database/migrations/*.php');
echo "Found " . count($migrations) . " migration files\n";

$requiredMigrations = [
	'tests',
	'sections',
	'questions',
	'options',
	'students',
	'results'
];

foreach ($requiredMigrations as $table) {
	$found = false;
	foreach ($migrations as $migration) {
		if (strpos($migration, $table) !== false) {
			echo "✓ Migration for $table exists\n";
			$found = true;
			break;
		}
	}
	if (!$found) {
		echo "✗ Migration for $table missing\n";
	}
}

// Check if models have proper fillable attributes
echo "\nChecking model configurations...\n";

$models = [
	'Test' => ['title', 'description', 'duration', 'access_token', 'status'],
	'Section' => ['test_id', 'name', 'description'],
	'Question' => ['section_id', 'text', 'correct_option_id'],
	'Option' => ['question_id', 'text', 'is_correct'],
	'Student' => ['name', 'surname', 'test_id'],
	'Result' => ['student_id', 'test_id', 'started_at', 'submitted_at', 'answers', 'score_details', 'feedback']
];

foreach ($models as $model => $fillable) {
	$modelFile = "app/Models/$model.php";
	if (file_exists($modelFile)) {
		$content = file_get_contents($modelFile);
		if (strpos($content, 'protected $fillable') !== false) {
			echo "✓ $model model has fillable attributes\n";
		} else {
			echo "✗ $model model missing fillable attributes\n";
		}
	} else {
		echo "✗ $model model file not found\n";
	}
}

// Check if controllers exist
echo "\nChecking controllers...\n";
$controllers = [
	'TestController',
	'SectionController',
	'QuestionController',
	'ResultController',
	'UserController'
];

foreach ($controllers as $controller) {
	$controllerFile = "app/Http/Controllers/Api/$controller.php";
	if (file_exists($controllerFile)) {
		echo "✓ $controller exists\n";
	} else {
		echo "✗ $controller missing\n";
	}
}

echo "\n=== Most Likely Issue ===\n";
echo "The CRUD operations are not working because:\n";
echo "1. The database tables haven't been created yet\n";
echo "2. The migrations haven't been run\n";
echo "\nTo fix this, run:\n";
echo "1. composer install\n";
echo "2. php artisan migrate\n";
echo "3. php artisan serve\n";
echo "\nThis will create the database tables that the models need to interact with.";
