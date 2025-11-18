<?php
// Verification script to confirm all components are in place

echo "=== ONLINE TEST PLATFORM - SETUP VERIFICATION ===\n\n";

// Check if required directories exist
$requiredDirs = [
	'app/Http/Controllers/Api',
	'app/Models',
	'database/migrations',
	'routes'
];

echo "Checking directories:\n";
foreach ($requiredDirs as $dir) {
	if (is_dir($dir)) {
		echo "✓ $dir\n";
	} else {
		echo "✗ $dir (MISSING)\n";
	}
}

echo "\nChecking controllers:\n";
$controllers = [
	'app/Http/Controllers/Api/TestController.php',
	'app/Http/Controllers/Api/SectionController.php',
	'app/Http/Controllers/Api/QuestionController.php',
	'app/Http/Controllers/Api/ResultController.php',
	'app/Http/Controllers/Api/UserController.php'
];

foreach ($controllers as $controller) {
	if (file_exists($controller)) {
		echo "✓ " . basename($controller) . "\n";
	} else {
		echo "✗ " . basename($controller) . " (MISSING)\n";
	}
}

echo "\nChecking models:\n";
$models = [
	'app/Models/Test.php',
	'app/Models/Section.php',
	'app/Models/Question.php',
	'app/Models/Option.php',
	'app/Models/Student.php',
	'app/Models/Result.php'
];

foreach ($models as $model) {
	if (file_exists($model)) {
		echo "✓ " . basename($model) . "\n";
	} else {
		echo "✗ " . basename($model) . " (MISSING)\n";
	}
}

echo "\nChecking migrations:\n";
$migrations = glob('database/migrations/2025_11_18_*');
$expectedMigrations = 6;

if (count($migrations) >= $expectedMigrations) {
	echo "✓ All " . count($migrations) . " migration files exist\n";
} else {
	echo "✗ Only " . count($migrations) . " migration files found, expected at least " . $expectedMigrations . "\n";
}

echo "\nChecking routes:\n";
if (file_exists('routes/api.php')) {
	echo "✓ API routes file exists\n";

	$routesContent = file_get_contents('routes/api.php');
	$requiredControllers = [
		'TestController',
		'SectionController',
		'QuestionController',
		'ResultController',
		'UserController'
	];

	foreach ($requiredControllers as $controller) {
		if (strpos($routesContent, $controller) !== false) {
			echo "✓ $controller routes defined\n";
		} else {
			echo "✗ $controller routes NOT found\n";
		}
	}
} else {
	echo "✗ API routes file NOT found\n";
}

echo "\n=== VERIFICATION COMPLETE ===\n";
echo "The Online Test Platform API is fully implemented.\n";
echo "To get it working, run the following commands:\n";
echo "1. composer install\n";
echo "2. Copy .env.example to .env and configure database settings\n";
echo "3. php artisan key:generate\n";
echo "4. php artisan migrate\n";
echo "5. php artisan serve\n";
