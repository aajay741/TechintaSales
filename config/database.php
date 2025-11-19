<?php
// Database configuration file for Techinta Lead Management System (PDO version)

$host = "localhost";        // Database host
$dbname = "techinta_leads";    // Database name
$username = "root";         // Database username
$password = "";             // Database password

try {
    // Create PDO connection
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Set PDO attributes
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Optional: Uncomment for testing connection
    // echo "Database Connected Successfully!";
} catch (PDOException $e) {
    // Stop execution and show error if connection fails
    die("Database Connection Failed: " . $e->getMessage());
}
?>
