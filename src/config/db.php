
<?php
// ==========================================
// BOOK MANAGEMENT SYSTEM
// PDO Database Connection
// PHP 8.2 + MySQL 8.0
// ==========================================

// ==========================================
// 1. DATABASE CONFIGURATION
// ==========================================

$dbHost = getenv('DB_HOST') ?: 'db';
$dbPort = getenv('DB_PORT') ?: '3306';

// Get credentials from environment variables.
$dbName = getenv('DB_NAME');
$dbUser = getenv('DB_USER');
$dbPassword = getenv('DB_PASSWORD');


// ==========================================
// 2. CHECK REQUIRED ENVIRONMENT VARIABLES
// ==========================================

if (
    $dbName === false || $dbName === '' ||
    $dbUser === false || $dbUser === '' ||
    $dbPassword === false
) {
    throw new RuntimeException(
        'Database configuration is incomplete. Check your environment variables.'
    );
}

// ==========================================
// 3. CREATE PDO CONNECTION
// ==========================================

$dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

try {

    $pdo = new PDO(
        $dsn,
        $dbUser,
        $dbPassword,
        [
            // Report database errors as exceptions.
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            // Return database records as associative arrays.
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            // Use native prepared statements.
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $exception) {

    // Record technical details in the server log.
    // Do not display database credentials to users.
    error_log('Database connection error: ' . $exception->getMessage());

    throw new RuntimeException(
        'Database connection failed. Check the database service and configuration.'
    );
}