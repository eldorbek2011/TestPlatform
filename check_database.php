<?php
// Check database connection and content
require_once 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

// Load environment variables
$env = parse_ini_file('.env');

$capsule = new Capsule;

$capsule->addConnection([
    'driver'    => 'mysql',
    'host'      => $env['DB_HOST'] ?? '127.0.0.1',
    'database'  => $env['DB_DATABASE'] ?? 'TestPlatform',
    'username'  => $env['DB_USERNAME'] ?? 'root',
    'password'  => $env['DB_PASSWORD'] ?? '',
    'charset'   => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix'    => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "=== Database Connection Check ===\n";

try {
    // Test connection
    $connection = $capsule->getConnection();
    echo "✓ Database connection successful\n";
    
    // Check if sections table exists
    $sectionsExist = $connection->getSchemaBuilder()->hasTable('sections');
    echo "Sections table exists: " . ($sectionsExist ? "Yes" : "No") . "\n";
    
    if ($sectionsExist) {
        // Count sections
        $sectionsCount = $connection->table('sections')->count();
        echo "Number of sections: $sectionsCount\n";
        
        if ($sectionsCount > 0) {
            // Show first few sections
            $sections = $connection->table('sections')->take(5)->get();
            echo "Sample sections:\n";
            foreach ($sections as $section) {
                echo "  - ID: {$section->id}, Name: {$section->name}\n";
            }
        } else {
            echo "No sections found in database\n";
        }
    }
    
    // Check other tables
    $testsExist = $connection->getSchemaBuilder()->hasTable('tests');
    echo "Tests table exists: " . ($testsExist ? "Yes" : "No") . "\n";
    
    if ($testsExist) {
        $testsCount = $connection->table('tests')->count();
        echo "Number of tests: $testsCount\n";
    }
    
} catch (Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}