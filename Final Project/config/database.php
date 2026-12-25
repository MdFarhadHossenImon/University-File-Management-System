<?php
// Database connection configuration
$host = getenv("DB_HOST") ?: "localhost";
$dbname = getenv("DB_NAME") ?: "university_file_system";
$username = getenv("DB_USER") ?: "root";  // Change in production
$password = getenv("DB_PASSWORD") ?: "";      // Change in production

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>