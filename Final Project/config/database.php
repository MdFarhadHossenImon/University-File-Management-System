<?php
// Database connection configuration
$host = "localhost";
$dbname = "university_file_system";
$username = "root";  // Change in production
$password = "";      // Change in production

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>