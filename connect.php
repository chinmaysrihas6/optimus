<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'portfolio_db');
define('DB_CHARSET', 'utf8mb4');

try {
    // Create PDO connection with proper charset
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    
    // Set PDO error mode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Disable prepared statement emulation for security
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Database connection failed",
        "details" => $e->getMessage()
    ]);
    exit();
}
?>
<?php
header('Content-Type: application/json');
require_once 'config.php';

$action = $_GET['action'] ?? '';

if ($action === 'add_stock') {
    // Extract data with SNAKE_CASE (matching database columns)
    $symbol = $_POST['symbol'] ?? '';
    $name = $_POST['name'] ?? '';
    $invested_price = $_POST['invested_price'] ?? 0;           // ← snake_case
    $no_of_shares = $_POST['no_of_shares'] ?? 0;               // ← snake_case
    $date_of_investment = $_POST['date_of_investment'] ?? '';  // ← snake_case
    $sector = $_POST['sector'] ?? '';
    $market_cap = $_POST['market_cap'] ?? '';                  // ← snake_case

    if (empty($symbol) || empty($name) || !$invested_price || !$no_of_shares) {
        echo json_encode(["success" => false, "error" => "Missing required fields"]);
        exit();
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO stocks 
            (symbol, name, invested_price, no_of_shares, date_of_investment, sector, market_cap)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $symbol,
            $name,
            $invested_price,
            $no_of_shares,
            $date_of_investment,
            $sector,
            $market_cap
        ]);
        
        echo json_encode(["success" => true, "message" => "Stock added successfully"]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "error" => "Failed to add stock: " . $e->getMessage()]);
    }
}
elseif ($action === 'get_stocks') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM stocks ORDER BY created_at DESC");
        $stmt->execute();
        $stocks = $stmt->fetchAll();
        
        echo json_encode(["success" => true, "data" => $stocks]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
}
elseif ($action === 'delete_stock') {
    $symbol = $_POST['symbol'] ?? '';
    
    if (empty($symbol)) {
        echo json_encode(["success" => false, "error" => "Symbol required"]);
        exit();
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM stocks WHERE symbol = ?");
        $stmt->execute([$symbol]);
        
        echo json_encode(["success" => true, "message" => "Stock deleted"]);
        
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
}
else {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid action"]);
}
?>

<?php
/*
$servername = "localhost";
$username = "root"; // Your phpMyAdmin username
$password = ""; // Your phpMyAdmin password
$dbname = "portfolio_db";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}*/
?>