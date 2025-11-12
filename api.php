<?php
header("Content-Type: application/json");
require 'config.php';

/*if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Only POST requests are allowed"]);
    exit();
}

if (!isset($_GET['action']) || $_GET['action'] !== 'add_stock') {
    echo json_encode(["error" => "Invalid action"]);
    exit();
}*/
$method = $_SERVER['REQUEST_METHOD'];

if (!isset($_GET['action'])) {
    echo json_encode(["error" => "No action specified"]);
    exit();
}

$action = $_GET['action'];

// your insert code continues here...

switch($action) {
    case 'get_stocks':
        $stmt = $pdo->query("SELECT * FROM stocks ORDER BY symbol");
        $stocks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($stocks);
        break;
        
    case 'add_stock':
        try {
            $symbol = $_POST['symbol'];
            $name = $_POST['name'];
            $date_of_investment = $_POST['date_of_investment']; // match the JS key
            $invested_price = $_POST['invested_price'];
            $no_of_shares = $_POST['no_of_shares'];
            $sector = $_POST['sector'];
            $market_cap = $_POST['market_cap'];

            $stmt = $pdo->prepare("INSERT INTO stocks 
                (symbol, name, date_of_investment, invested_price, no_of_shares, sector, market_cap) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([$symbol, $name, $date_of_investment, $invested_price, $no_of_shares, $sector, $market_cap]);

            echo json_encode(['success' => $result]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
        break;




        
    case 'remove_stock':
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM stocks WHERE id = ?");
        $result = $stmt->execute([$id]);
        echo json_encode(['success' => $result]);
        break;
        
    case 'update_prices':
        // Simulate price updates (you can integrate with real API later)
        $stmt = $pdo->query("SELECT id, current_price FROM stocks");
        $stocks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach($stocks as $stock) {
            $change = (mt_rand(-100, 100) / 100) * 0.01; // Small random change
            $new_price = max(0.01, $stock['current_price'] + $change);
            
            $update_stmt = $pdo->prepare("UPDATE stocks SET current_price = ? WHERE id = ?");
            $update_stmt->execute([$new_price, $stock['id']]);
        }
        
        echo json_encode(['success' => true]);
        break;
    
}
?>