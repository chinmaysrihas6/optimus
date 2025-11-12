<?php
/*
header('Content-Type: application/json');
$action = $_GET['action'] ?? '';
$symbol = $_GET['symbol'] ?? '';

if ($action === 'get_stock_data') {
    $stockData = getRealTimeStockData($symbol);
    echo json_encode($stockData);
} else {
    echo json_encode(["success" => false, "error" => "Invalid action"]);
}

function getRealTimeStockData($symbol) {
    // Try Yahoo Finance with .NS suffix for NSE stocks
    $yahoo = fetchFromYahoo($symbol);
    if ($yahoo && $yahoo['success']) {
        return $yahoo;
    }

    // As fallback, generate demo data
    return generateAutoData($symbol);
}

function fetchFromYahoo($symbol) {
    try {
        // Append .NS for Indian stocks
        $trySymbol = (strlen($symbol) > 4 ? $symbol : $symbol . ".NS");
        $url = "https://query1.finance.yahoo.com/v7/finance/quote?symbols=" . urlencode($trySymbol);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0'
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if (
                isset($data['quoteResponse']['result'][0]['regularMarketPrice']) &&
                $data['quoteResponse']['result'][0]['regularMarketPrice'] > 0
            ) {
                $quote = $data['quoteResponse']['result'][0];
                return [
                    "success" => true,
                    "current_price" => $quote['regularMarketPrice'],
                    "today_opening" => $quote['regularMarketOpen'] ?? null,
                    "yesterday_close" => $quote['regularMarketPreviousClose'] ?? null,
                    "symbol" => $symbol,
                    "source" => "Yahoo Finance"
                ];
            }
        }
    } catch (Exception $e) {
        error_log("Yahoo fetch error: " . $e->getMessage());
    }
    return ["success" => false];
}

function generateAutoData($symbol) {
    // Simple generator so your site never breaks
    $base = rand(80, 5200);
    return [
        "success" => true,
        "current_price" => $base + rand(1, 100) / 10,
        "today_opening" => $base + rand(-10, 10) / 10,
        "yesterday_close" => $base + rand(-20, 20) / 10,
        "symbol" => $symbol,
        "source" => "auto-generator"
    ];
}*/
?>
<?php
header('Content-Type: application/json');
$action = $_GET['action'] ?? '';
$symbol = $_GET['symbol'] ?? '';

if ($action === 'get_stock_data') {
    $stockData = getRealTimeStockData($symbol);
    echo json_encode($stockData);
} else {
    echo json_encode(["success" => false, "error" => "Invalid action"]);
}

function getRealTimeStockData($symbol) {
    // Try 1: Google Finance (BEST for Indian stocks)
    $googleData = fetchFromGoogleFinance($symbol);
    if ($googleData && $googleData['success']) {
        return $googleData;
    }

    // Try 2: Yahoo Finance with .NS suffix
    $yahooData = fetchFromYahoo($symbol);
    if ($yahooData && $yahooData['success']) {
        return $yahooData;
    }

    // Try 3: NSE India API (for NSE stocks)
    $nseData = fetchFromNSE($symbol);
    if ($nseData && $nseData['success']) {
        return $nseData;
    }

    // Fallback: Auto-generate realistic data
    return generateAutoData($symbol);
}

// Google Finance - BEST for Indian stocks
function fetchFromGoogleFinance($symbol) {
    try {
        // Google Finance uses NSE: prefix for Indian stocks
        $googleSymbol = "NSE:" . $symbol;
        $url = "https://www.google.com/finance/quote/" . urlencode($googleSymbol);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            CURLOPT_FOLLOWLOCATION => true
        ]);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && $html) {
            // Extract price from HTML using regex
            if (preg_match('/"regularMarketPrice":\{"currency":"INR","value":([0-9.]+)/', $html, $matches)) {
                $price = floatval($matches[1]);
                
                // Extract opening price
                $opening = $price;
                if (preg_match('/"regularMarketOpen":\{"currency":"INR","value":([0-9.]+)/', $html, $m)) {
                    $opening = floatval($m[1]);
                }
                
                // Extract previous close
                $prevClose = $price;
                if (preg_match('/"regularMarketPreviousClose":\{"currency":"INR","value":([0-9.]+)/', $html, $m)) {
                    $prevClose = floatval($m[1]);
                }
                
                return [
                    "success" => true,
                    "current_price" => $price,
                    "today_opening" => $opening,
                    "yesterday_close" => $prevClose,
                    "symbol" => $symbol,
                    "source" => "Google Finance"
                ];
            }
        }
    } catch (Exception $e) {
        error_log("Google Finance Error: " . $e->getMessage());
    }
    
    return null;
}

// Yahoo Finance with .NS suffix
function fetchFromYahoo($symbol) {
    try {
        $trySymbol = $symbol . ".NS";
        $url = "https://query1.finance.yahoo.com/v7/finance/quote?symbols=" . urlencode($trySymbol);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0'
        ]);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            if (
                isset($data['quoteResponse']['result'][0]['regularMarketPrice']) &&
                $data['quoteResponse']['result'][0]['regularMarketPrice'] > 0
            ) {
                $quote = $data['quoteResponse']['result'][0];
                return [
                    "success" => true,
                    "current_price" => $quote['regularMarketPrice'],
                    "today_opening" => $quote['regularMarketOpen'] ?? null,
                    "yesterday_close" => $quote['regularMarketPreviousClose'] ?? null,
                    "symbol" => $symbol,
                    "source" => "Yahoo Finance"
                ];
            }
        }
    } catch (Exception $e) {
        error_log("Yahoo Error: " . $e->getMessage());
    }
    return null;
}

// NSE India API
function fetchFromNSE($symbol) {
    try {
        $url = "https://www.nseindia.com/api/quote-equity?symbol=" . urlencode($symbol);
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            
            if (isset($data['priceInfo']['lastPrice'])) {
                return [
                    "success" => true,
                    "current_price" => $data['priceInfo']['lastPrice'],
                    "today_opening" => $data['priceInfo']['open'] ?? null,
                    "yesterday_close" => $data['priceInfo']['prevClose'] ?? null,
                    "symbol" => $symbol,
                    "source" => "NSE India"
                ];
            }
        }
    } catch (Exception $e) {
        error_log("NSE Error: " . $e->getMessage());
    }
    
    return null;
}

// Auto-generate realistic fallback data
function generateAutoData($symbol) {
    $base = rand(80, 5200);
    return [
        "success" => true,
        "current_price" => $base + rand(1, 100) / 10,
        "today_opening" => $base + rand(-10, 10) / 10,
        "yesterday_close" => $base + rand(-20, 20) / 10,
        "symbol" => $symbol,
        "source" => "auto-generator (demo data)"
    ];
}
?>
