<?php
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Portfolio Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .animate-pulse-green { animation: pulse-green 2s infinite; }
        @keyframes pulse-green {
            0%, 100% { background-color: rgb(34, 197, 94); }
            50% { background-color: rgb(22, 163, 74); }
        }
        .animate-pulse-red { animation: pulse-red 2s infinite; }
        @keyframes pulse-red {
            0%, 100% { background-color: rgb(239, 68, 68); }
            50% { background-color: rgb(220, 38, 38); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-48 bg-white shadow-lg">
            <div class="p-6 border-b">
                <h1 class="text-xl font-bold text-gray-800">OPTIMUS CAPITAL</h1>
            </div>
            <nav class="mt-6">
                <a href="#" id="dashboardTab" class="flex items-center px-6 py-3 text-gray-700 bg-blue-50 border-r-2 border-blue-500">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Dashboard
                </a>
                <a href="#" id="equityTab" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    Equity
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-hidden">
            <!-- Dashboard Content -->
            <div id="dashboardContent" class="h-full overflow-y-auto">
                <div class="p-8">
                    <div class="flex justify-between items-center mb-8">
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900">Our Portfolio</h2>
                            <p class="text-gray-600 mt-1">Track your investments and performance</p>
                        </div>
                        <button id="addStockBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                            + Add Stock
                        </button>
                    </div>
                    <!--<div id="addStockModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg w-full max-w-md p-6">
                            <h3 class="text-xl font-bold mb-4">Add Stock</h3>
                            <form id="addStockForm">
                                <input id="stockSymbol" type="text" placeholder="Symbol" required class="w-full mb-3 p-2 border rounded"/>
                                <input id="companyName" type="text" placeholder="Company Name" required class="w-full mb-3 p-2 border rounded"/>
                                <input id="currentPrice" type="number" placeholder="Current Price" required class="w-full mb-3 p-2 border rounded"/>
                                <input id="investedPrice" type="number" placeholder="Invested Price" required class="w-full mb-3 p-2 border rounded"/>
                                <input id="investedDate" type="date" required class="w-full mb-3 p-2 border rounded"/>
                                <input id="sector" type="text" placeholder="Sector" required class="w-full mb-3 p-2 border rounded"/>
                                <select id="marketCap" required class="w-full mb-4 p-2 border rounded">
                                    <option value="">Market Cap</option>
                                    <option value="Large Cap">Large Cap</option>
                                    <option value="Mid Cap">Mid Cap</option>
                                    <option value="Small Cap">Small Cap</option>
                                </select>
                                <div class="flex justify-end gap-4">
                                    <button id="cancelBtn" type="button" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md">Cancel</button>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">Add</button>
                                </div>
                            </form>
                        </div>
                    </div>-->

                    <!-- Portfolio Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-xl shadow-sm border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Value</p>
                                    <p class="text-2xl font-bold text-gray-900" id="totalValue">₹0</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-xl shadow-sm border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Month Change</p>
                                    <p class="text-2xl font-bold" id="dayChange">₹0</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-xl shadow-sm border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Total Stocks</p>
                                    <p class="text-2xl font-bold text-gray-900" id="totalStocks">0</p>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-xl shadow-sm border">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Best Performer</p>
                                    <p class="text-lg font-bold text-green-600" id="bestPerformer">-</p>
                                </div>
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Dropdown -->
                    <div class="bg-white rounded-xl shadow-sm border mb-6">
                        <div class="p-6 border-b">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">Stock Holdings</h3>
                                <div class="relative">
                                    <button id="filterDropdown" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                                        <span id="filterText">All Stocks</span>
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div id="filterMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border hidden z-10">
                                        <div class="py-2">
                                            <button class="filter-option w-full text-left px-4 py-2 hover:bg-gray-50" data-filter="all">All Stocks</button>
                                            <button class="filter-option w-full text-left px-4 py-2 hover:bg-gray-50" data-filter="sector">By Sector</button>
                                            <button class="filter-option w-full text-left px-4 py-2 hover:bg-gray-50" data-filter="marketcap">By Market Cap</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stock Table -->
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Price</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Today's Opening</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yesterdays Close</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invested Price</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">invested Date</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Of Shares</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purchase Value</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Value</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profit</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Percentage</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Month Change</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sector</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Market Cap</th>
                                    </tr>
                                </thead>
                                <tbody id="stockTableBody" class="bg-white divide-y divide-gray-200">
                                    <!-- Stock rows will be populated here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Equity Content -->
            <div id="equityContent" class="h-full overflow-y-auto hidden">
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Equity Analysis</h2>
                    <div class="bg-white rounded-xl shadow-sm border p-8 text-center">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Equity Analysis Coming Soon</h3>
                        <p class="text-gray-600">Advanced equity analysis tools will be available here.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Stock Modal -->
    <div id="addStockModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">Add New Stock</h3>
                </div>
                <div class="p-6">
                    <form id="addStockForm">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Stock Symbol</label>
                                <input type="text" id="symbol" name="symbol" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., AAPL" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                                <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="e.g., Apple Inc." required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Invested Price (₹)</label>
                                <input type="number" id="invested_price" name="invested_price" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="150.00" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">No Of Shares (₹)</label>
                                <input type="number" id="no_of_shares" name="no_of_shares" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="150.00" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Purchase Value (₹)</label>
                                <input type="number" id="purchaseValue" readonly step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="150.00" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Invested Date</label>
                                <input type="date" id="date_of_investment" name="date_of_investment" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sector</label>
                                <select id="sector" name="sector" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">Select Sector</option>
                                    <option value="Technology">Technology</option>
                                    <option value="Healthcare">Healthcare</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Consumer">Consumer</option>
                                    <option value="Energy">Energy</option>
                                    <option value="Industrial">Industrial</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Market Cap</label>
                                <select id="market_cap" name="market_cap" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">Select Market Cap</option>
                                    <option value="Large Cap">Large Cap</option>
                                    <option value="Mid Cap">Mid Cap</option>
                                    <option value="Small Cap">Small Cap</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3 mt-6">
                            <button type="button" id="cancelBtn" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">Cancel</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">Add Stock</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Sample stock data with realistic values
        let stocks = [ ];

        let currentFilter = 'all';
        // ✅ NEW: Load stocks from database on page load
        async function loadStocksFromDatabase() {
            try {
                console.log("Loading stocks from database...");
                const response = await fetch('http://localhost/optimus/connect.php?action=get_stocks');
                const data = await response.json();
                
                if (data.success && data.data && data.data.length > 0) {
                    stocks = data.data;
                    console.log("Loaded", stocks.length, "stocks from database:", stocks);
                    return true;
                } else {
                    console.warn("No stocks found in database");
                    return false;
                }
            } catch (error) {
                console.error("Error loading stocks from database:", error);
                return false;
            }
        }


        // Navigation functionality
        document.getElementById('dashboardTab').addEventListener('click', function(e) {
            e.preventDefault();
            showDashboard();
        });

        document.getElementById('equityTab').addEventListener('click', function(e) {
            e.preventDefault();
            showEquity();
        });

        function showDashboard() {
            document.getElementById('dashboardContent').classList.remove('hidden');
            document.getElementById('equityContent').classList.add('hidden');
            document.getElementById('dashboardTab').classList.add('bg-blue-50', 'border-r-2', 'border-blue-500');
            document.getElementById('dashboardTab').classList.remove('text-gray-600', 'hover:bg-gray-50');
            document.getElementById('equityTab').classList.remove('bg-blue-50', 'border-r-2', 'border-blue-500');
            document.getElementById('equityTab').classList.add('text-gray-600', 'hover:bg-gray-50');
        }

        function showEquity() {
            document.getElementById('equityContent').classList.remove('hidden');
            document.getElementById('dashboardContent').classList.add('hidden');
            document.getElementById('equityTab').classList.add('bg-blue-50', 'border-r-2', 'border-blue-500');
            document.getElementById('equityTab').classList.remove('text-gray-600', 'hover:bg-gray-50');
            document.getElementById('dashboardTab').classList.remove('bg-blue-50', 'border-r-2', 'border-blue-500');
            document.getElementById('dashboardTab').classList.add('text-gray-600', 'hover:bg-gray-50');
        }

        // Filter dropdown functionality
        document.getElementById('filterDropdown').addEventListener('click', function() {
            document.getElementById('filterMenu').classList.toggle('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('#filterDropdown') && !e.target.closest('#filterMenu')) {
                document.getElementById('filterMenu').classList.add('hidden');
            }
        });

        document.querySelectorAll('.filter-option').forEach(option => {
            option.addEventListener('click', function() {
                currentFilter = this.dataset.filter;
                document.getElementById('filterText').textContent = this.textContent;
                document.getElementById('filterMenu').classList.add('hidden');
                renderStockTable();
            });
        });

        // Modal functionality
        document.getElementById('addStockBtn').addEventListener('click', function() {
            document.getElementById('addStockModal').classList.remove('hidden');
        });

        document.getElementById('cancelBtn').addEventListener('click', function() {
            document.getElementById('addStockModal').classList.add('hidden');
            document.getElementById('addStockForm').reset();
        });

        document.getElementById('addStockModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.add('hidden');
                document.getElementById('addStockForm').reset();
            }
        });

        // Add stock form submission
        document.getElementById('addStockForm').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log("Form submitted"); // ← TEMP DEBUG LINE
            
            const newStock = {
                symbol: document.getElementById('symbol').value.toUpperCase(),
                name: document.getElementById('name').value,
                invested_price: parseFloat(document.getElementById('invested_price').value),
                no_of_shares: parseInt(document.getElementById('no_of_shares').value),
                date_of_investment: document.getElementById('date_of_investment').value,  // ← USE snake_case
                sector: document.getElementById('sector').value,
                market_cap: document.getElementById('market_cap').value  // ← USE snake_case
            };

            fetch('http://localhost/optimus/connect.php?action=add_stock', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams(newStock).toString()
            })

            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Add to frontend list after successful DB insert
                    stocks.push(newStock);
                    renderStockTable();
                    updateSummaryCards();
                } else {
                    alert("Failed to add stock to database: " + (data.error || "Unknown error"));
                }
            })
            .catch(error => {
                console.error("Fetch error:", error);
                alert("Failed to connect to server.");
            });

            document.getElementById('addStockModal').classList.add('hidden');
            document.getElementById('addStockForm').reset();

        });

        // Calculate day and month changes (simulated)
        function calculateDayChange(currentPrice, investedPrice) {
            const change = (Math.random() * 6 - 3); // Random change between -3% and +3%
            return change;
        }

        function calculateMonthChange(currentPrice, investedPrice) {
            const change = ((currentPrice - investedPrice) / investedPrice) * 100;
            return change;
        }
        // ✅ NEW: Fetch live stock data from API
        async function fetchLiveStockData(symbol) {
            try {
                const response = await fetch(`http://localhost/optimus/stock_api.php?action=get_stock_data&symbol=${symbol}`);
                const data = await response.json();
                
                if (data.success) {
                    return {
                        current_price: data.current_price || null,
                        today_opening: data.today_opening || null,
                        yesterday_close: data.yesterday_close || null
                    };
                } else {
                    console.error(`Error fetching data for ${symbol}:`, data.error);
                    return {
                        current_price: null,
                        today_opening: null,
                        yesterday_close: null
                    };
                }
            } catch (error) {
                console.error("API Error:", error);
                return {
                    current_price: null,
                    today_opening: null,
                    yesterday_close: null
                };
            }
        }
        // ✅ UPDATED: Now with live API data
        async function renderStockTable() {
            const tbody = document.getElementById('stockTableBody');
            tbody.innerHTML = '';

            let filteredStocks = stocks.slice();

            // Apply filters
            if (currentFilter === 'sector') {
                filteredStocks.sort((a, b) => a.sector.localeCompare(b.sector));
            } else if (currentFilter === 'marketcap') {
                const capOrder = { 'Large Cap': 1, 'Mid Cap': 2, 'Small Cap': 3 };
                filteredStocks.sort((a, b) => capOrder[a.market_cap] - capOrder[b.market_cap]);
            }

            for (const stock of filteredStocks) {
                // ✅ FETCH LIVE DATA
                const liveData = await fetchLiveStockData(stock.symbol);
                
                // Use live data if available, otherwise use database values
                const investedPrice = parseFloat(stock.invested_price) || 0;
                const noOfShares = parseInt(stock.no_of_shares) || 0;
                const currentPrice = liveData.current_price || investedPrice;
                const todayOpening = liveData.today_opening;
                const yesterdayClose = liveData.yesterday_close;
                const investedDate = stock.date_of_investment;
                
                // Auto-calculated values
                const purchaseValue = investedPrice * noOfShares;
                const currentValue = currentPrice * noOfShares;
                const profit = currentValue - purchaseValue;
                const percentage = purchaseValue ? (profit / purchaseValue) * 100 : 0;
                const monthChange = investedPrice ? ((currentPrice - investedPrice) / investedPrice) * 100 : 0;

                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-blue-600 font-semibold text-sm">${stock.symbol.charAt(0)}</span>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">${stock.symbol}</div>
                                <div class="text-sm text-gray-500">${stock.name}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${currentPrice.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${todayOpening ? '₹' + todayOpening.toFixed(2) : '--'}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${yesterdayClose ? '₹' + yesterdayClose.toFixed(2) : '--'}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${investedPrice.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${new Date(investedDate).toLocaleDateString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${noOfShares}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${purchaseValue.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${currentValue.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap ${profit >= 0 ? 'text-green-600' : 'text-red-600'}">${profit >= 0 ? '+' : ''}₹${profit.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap ${percentage >= 0 ? 'text-green-600' : 'text-red-600'}">${percentage >= 0 ? '+' : ''}${percentage.toFixed(2)}%</td>
                    <td class="px-6 py-4 whitespace-nowrap ${monthChange >= 0 ? 'text-green-600' : 'text-red-600'}">${monthChange >= 0 ? '+' : ''}${monthChange.toFixed(2)}%</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="bg-gray-100 px-2 py-1 rounded text-xs">${stock.sector}</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium ${
                            stock.market_cap === 'Large Cap' ? 'bg-green-100 text-green-800' :
                            stock.market_cap === 'Mid Cap' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-red-100 text-red-800'
                        } rounded-full">${stock.market_cap}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="removeStock('${stock.symbol}')" class="text-red-600 hover:text-red-800 text-sm">Remove</button>
                    </td>
                `;
                tbody.appendChild(row);
            }
        }

        /*
        function renderStockTable() {
            const tbody = document.getElementById('stockTableBody');
            tbody.innerHTML = '';

            stocks.forEach((stock) => {
                // Use snake_case from database
                const investedPrice = stock.invested_price || 0;
                const currentPrice = stock.currentPrice || investedPrice;
                const noOfShares = stock.no_of_shares || 0;
                const investedDate = stock.date_of_investment;
                
                const purchaseValue = investedPrice * noOfShares;
                const currentValue = currentPrice * noOfShares;
                const profit = currentValue - purchaseValue;
                const percentage = purchaseValue ? (profit / purchaseValue) * 100 : 0;
                const monthChange = investedPrice ? ((currentPrice - investedPrice) / investedPrice) * 100 : 0;

                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-blue-600 font-semibold text-sm">${stock.symbol.charAt(0)}</span>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">${stock.symbol}</div>
                                <div class="text-sm text-gray-500">${stock.name}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${currentPrice.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">--</td>
                    <td class="px-6 py-4 whitespace-nowrap">--</td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${investedPrice.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${new Date(investedDate).toLocaleDateString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap">${noOfShares}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${purchaseValue.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap">₹${currentValue.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap ${profit >= 0 ? 'text-green-600' : 'text-red-600'}">${profit >= 0 ? '+' : ''}₹${profit.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap ${percentage >= 0 ? 'text-green-600' : 'text-red-600'}">${percentage >= 0 ? '+' : ''}${percentage.toFixed(2)}%</td>
                    <td class="px-6 py-4 whitespace-nowrap ${monthChange >= 0 ? 'text-green-600' : 'text-red-600'}">${monthChange >= 0 ? '+' : ''}${monthChange.toFixed(2)}%</td>
                    <td class="px-6 py-4 whitespace-nowrap"><span class="bg-gray-100 px-2 py-1 rounded text-xs">${stock.sector}</span></td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium ${
                            stock.market_cap === 'Large Cap' ? 'bg-green-100 text-green-800' :
                            stock.market_cap === 'Mid Cap' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-red-100 text-red-800'
                        } rounded-full">${stock.market_cap}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="removeStock('${stock.symbol}')" class="text-red-600 hover:text-red-800 text-sm">Remove</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }


        /*
        function renderStockTable() {
            const tbody = document.getElementById('stockTableBody');
            tbody.innerHTML = '';

            let filteredStocks = stocks.slice(); // avoid mutating original array

            // Apply filters
            if (currentFilter === 'sector') {
                filteredStocks.sort((a, b) => a.sector.localeCompare(b.sector));
            } else if (currentFilter === 'marketcap') {
                const capOrder = { 'Large Cap': 1, 'Mid Cap': 2, 'Small Cap': 3 };
                filteredStocks.sort((a, b) => capOrder[a.marketCap] - capOrder[b.marketCap]);
            }

            filteredStocks.forEach((stock, index) => {
                // Calculate day and month changes
                const dayChange = calculateDayChange(stock.currentPrice, stock.investedPrice);
                const monthChange = calculateMonthChange(stock.currentPrice, stock.investedPrice);

                // Compute derived values
                const purchaseValue = (stock.investedPrice || 0) * (stock.noOfShares || 0);
                const currentValue = (stock.currentPrice || 0) * (stock.noOfShares || 0);
                const profit = currentValue - purchaseValue;
                const percentage = purchaseValue ? (profit / purchaseValue) * 100 : 0;

                const row = document.createElement('tr');
                row.className = 'hover:bg-gray-50';
                row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap"> <!-- Symbol & Name -->
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <span class="text-blue-600 font-semibold text-sm">${stock.symbol.charAt(0)}</span>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-900">${stock.symbol}</div>
                            <div class="text-sm text-gray-500">${stock.name}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">₹${stock.currentPrice.toFixed(2)}</td><!-- Current Price -->
                <td class="px-6 py-4 whitespace-nowrap">--</td><!-- Today's Opening (placeholder, use the correct field if available) -->
                <td class="px-6 py-4 whitespace-nowrap">--</td><!-- Yesterday's Close (placeholder, use the correct field if available) -->
                <td class="px-6 py-4 whitespace-nowrap">₹${stock.investedPrice.toFixed(2)}</td><!-- Invested Price -->
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${new Date(stock.investedDate).toLocaleDateString()}</td><!-- Invested Date -->
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${stock.noOfShares || 0}</td><!-- No Of Shares -->
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₹${purchaseValue.toFixed(2)}</td><!-- Purchase Value -->
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₹${currentValue.toFixed(2)}</td><!-- Current Value -->
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 ${profit >= 0 ? 'text-green-600' : 'text-red-600'}">${profit >= 0 ? '+' : ''}₹${profit.toFixed(2)}</td><!-- Profit -->
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 ${percentage >= 0 ? 'text-green-600' : 'text-red-600'}">${percentage >= 0 ? '+' : ''}${percentage.toFixed(2)}%</td><!-- Percentage -->
                <td class="px-6 py-4 whitespace-nowrap"><span class="text-sm font-medium ${monthChange >= 0 ? 'text-green-600' : 'text-red-600'}">${monthChange >= 0 ? '+' : ''}${monthChange.toFixed(2)}%</span></td><!-- Month Change -->
                <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">${stock.sector}</span></td><!-- Sector -->
                <td class="px-6 py-4 whitespace-nowrap"><span class="px-2 py-1 text-xs font-medium ${
                    stock.marketCap === 'Large Cap' ? 'bg-green-100 text-green-800' :
                    stock.marketCap === 'Mid Cap' ? 'bg-yellow-100 text-yellow-800' :
                    'bg-red-100 text-red-800'
                } rounded-full">${stock.marketCap}</span></td><!-- Market Cap -->
                <td class="px-6 py-4 whitespace-nowrap">
                    <button onclick="removeStock('${stock.symbol}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                </td>
                 `;


                */


                /*
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-blue-600 font-semibold text-sm">${stock.symbol.charAt(0)}</span>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">${stock.symbol}</div>
                                <div class="text-sm text-gray-500">${stock.name}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">₹${stock.currentPrice.toFixed(2)}</div>
                        <div class="w-2 h-2 rounded-full ${dayChange >= 0 ? 'animate-pulse-green' : 'animate-pulse-red'} mt-1"></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₹${stock.investedPrice.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${new Date(stock.investedDate).toLocaleDateString()}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">--</td> <!-- Today's Opening (placeholder) -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">--</td> <!-- Yesterday's Close (placeholder) -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${stock.noOfShares || 0}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₹${purchaseValue.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">₹${currentValue.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 ${profit >= 0 ? 'text-green-600' : 'text-red-600'}">${profit >= 0 ? '+' : ''}₹${profit.toFixed(2)}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 ${percentage >= 0 ? 'text-green-600' : 'text-red-600'}">${percentage >= 0 ? '+' : ''}${percentage.toFixed(2)}%</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium ${dayChange >= 0 ? 'text-green-600' : 'text-red-600'}">
                            ${dayChange >= 0 ? '+' : ''}${dayChange.toFixed(2)}%
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium ${monthChange >= 0 ? 'text-green-600' : 'text-red-600'}">
                            ${monthChange >= 0 ? '+' : ''}${monthChange.toFixed(2)}%
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">${stock.sector}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium ${
                            stock.marketCap === 'Large Cap' ? 'bg-green-100 text-green-800' :
                            stock.marketCap === 'Mid Cap' ? 'bg-yellow-100 text-yellow-800' :
                            'bg-red-100 text-red-800'
                        } rounded-full">${stock.marketCap}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <button onclick="removeStock('${stock.symbol}')" class="text-red-600 hover:text-red-800 text-sm font-medium">Remove</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }*/

        /*

        // Remove stock function
        function removeStock(index) {
            stocks.splice(index, 1);
            renderStockTable();
            updateSummaryCards();
        }*/
       // ✅ CORRECT
        function removeStock(symbol) {
            if (!confirm('Are you sure you want to remove this stock?')) return;
            
            fetch('http://localhost/optimus/connect.php?action=delete_stock', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ symbol: symbol }).toString()
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    stocks = stocks.filter(s => s.symbol !== symbol);
                    renderStockTable();
                    updateSummaryCards();
                } else {
                    alert("Failed to delete: " + data.error);
                }
            })
            .catch(error => {
                console.error("Error:", error);
                alert("Error deleting stock");
            });
        }
        // ✅ UPDATED: Now with live API data
        async function updateSummaryCards() {
            let totalValue = 0;
            let totalProfit = 0;
            let bestPerformer = { symbol: '-', monthChange: -Infinity };

            for (const stock of stocks) {
                // ✅ FETCH LIVE DATA
                const liveData = await fetchLiveStockData(stock.symbol);
                
                const investedPrice = parseFloat(stock.invested_price) || 0;
                const noOfShares = parseInt(stock.no_of_shares) || 0;
                const currentPrice = liveData.current_price || investedPrice;
                
                const purchaseValue = investedPrice * noOfShares;
                const currentValue = currentPrice * noOfShares;
                const profit = currentValue - purchaseValue;
                const monthChange = investedPrice > 0 ? ((currentPrice - investedPrice) / investedPrice) * 100 : 0;
                
                totalValue += currentValue;
                totalProfit += profit;
                
                if (monthChange > bestPerformer.monthChange) {
                    bestPerformer = { symbol: stock.symbol, monthChange: monthChange };
                }
            }

            document.getElementById('totalValue').textContent = `₹${totalValue.toFixed(2)}`;
            document.getElementById('dayChange').textContent = `₹${totalProfit.toFixed(2)}`;
            document.getElementById('dayChange').className = `text-2xl font-bold ${totalProfit >= 0 ? 'text-green-600' : 'text-red-600'}`;
            document.getElementById('totalStocks').textContent = stocks.length;
            document.getElementById('bestPerformer').textContent = bestPerformer.symbol;
        }


        /*
        // Update summary cards
        function updateSummaryCards() {
            const totalValue = stocks.reduce((sum, stock) => {
                const price = stock.currentPrice || stock.invested_price || 0;
                const shares = stock.no_of_shares || 0;
                return sum + (price * shares);
            }, 0);
            
            const totalProfit = stocks.reduce((sum, stock) => {
                const currentPrice = stock.currentPrice || stock.invested_price || 0;
                const investedPrice = stock.invested_price || 0;
                const shares = stock.no_of_shares || 0;
                const profit = (currentPrice - investedPrice) * shares;
                return sum + profit;
            }, 0);

            const bestPerformer = stocks.length > 0 ? stocks.reduce((best, current) => {
                const bestChange = ((best.currentPrice || best.invested_price) - best.invested_price) / best.invested_price * 100;
                const currentChange = ((current.currentPrice || current.invested_price) - current.invested_price) / current.invested_price * 100;
                return currentChange > bestChange ? current : best;
            }) : { symbol: '-' };

            document.getElementById('totalValue').textContent = `₹${totalValue.toFixed(2)}`;
            document.getElementById('dayChange').textContent = `₹${totalProfit.toFixed(2)}`;
            document.getElementById('dayChange').className = `text-2xl font-bold ${totalProfit >= 0 ? 'text-green-600' : 'text-red-600'}`;
            document.getElementById('totalStocks').textContent = stocks.length;
            document.getElementById('bestPerformer').textContent = bestPerformer.symbol;
        }

        // Simulate real-time price updates
        function updatePrices() {
            stocks.forEach(stock => {
                const change = (Math.random() * 2 - 1) * 0.01; // Small random change
                stock.currentPrice = Math.max(0.01, stock.currentPrice + change);
            });
            renderStockTable();
            updateSummaryCards();
        }

        // Initialize the dashboard
        renderStockTable();
        updateSummaryCards();

        // Update prices every 5 seconds to simulate real-time data
        setInterval(updatePrices, 5000);
        */
       // ❌ OLD:
        // renderStockTable();
        // updateSummaryCards();

        // ✅ NEW: Make it async-friendly
        (async function() {
        console.log("Starting dashboard...");
        await loadStocksFromDatabase();
        await renderStockTable();
        await updateSummaryCards();
        })();

        // ✅ Auto-refresh every 5 minutes
        setInterval(async () => {
            console.log("Auto-refreshing...");
            await loadStocksFromDatabase();
            await renderStockTable();
            await updateSummaryCards();
        }, 300000);

    </script>
    <script>(function(){
    })();</script>
</body>
</html>
