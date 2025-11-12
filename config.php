<?php
$host = "localhost";
$user = "root";
$password = ""; // your DB password if any
$db   = "portfolio_db";

// DSN (Data Source Name) for PDO
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    // Create PDO instance
    $pdo = new PDO($dsn, $user, $password);

    // Set PDO attributes
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

} catch (PDOException $e) {
    http_response_code(500);
    
    // Log error to file (optional)
    // error_log("DB Connection Error: " . $e->getMessage());
    
    echo json_encode([
        "success" => false,  // Add success flag for consistency
        "error" => "Database connection failed",
        "message" => $e->getMessage()
    ]);
    exit();
}
?>
