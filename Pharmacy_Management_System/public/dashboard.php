<?php
use src\Utilities\JsonStorage;

session_start();

require_once __DIR__ . "/../bootstrap.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8');

$medicineStorage = new JsonStorage(__DIR__ . "/../storage/medicines.json");
$salesStorage = new JsonStorage(__DIR__ . "/../storage/sales.json");
$customerStorage = new JsonStorage(__DIR__ . "/../storage/data.json");

$medicines = $medicineStorage->read();
$medicineCount = count($medicines);
$salesCount = count($salesStorage->read());
$customerCount = count($customerStorage->read());
$outOfStockCount = count(array_filter($medicines, static fn($item) => isset($item['stock']) && intval($item['stock']) <= 0));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pharmacy Management System</title>
    <style>
        :root {
            --bg: #f1f5fb;
            --surface: #ffffff;
            --primary: #0d6efd;
            --primary-strong: #0b5ed7;
            --text: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
            --danger: #dc3545;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .app {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: linear-gradient(180deg, #0d6efd 0%, #1d4ed8 100%);
            color: white;
            padding: 32px 24px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .brand {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 0.03em;
        }

        .side-menu {
            display: grid;
            gap: 12px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            text-decoration: none;
            color: white;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.08);
            transition: background 0.2s ease;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255, 255, 255, 0.18);
        }

        .menu-item .badge {
            background: rgba(255, 255, 255, 0.22);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
        }

        .menu-footer {
            margin-top: auto;
        }

        .main {
            padding: 32px;
        }

        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            margin-bottom: 28px;
        }

        .main-title {
            margin: 0;
            font-size: 34px;
        }

        .main-subtitle {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 15px;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 14px;
            text-decoration: none;
            color: white;
            background: var(--primary);
            border: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .btn:hover,
        .button:hover {
            background: var(--primary-strong);
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06);
        }

        .stat-label {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 12px;
        }

        .stat-value {
            font-size: 34px;
            font-weight: 700;
        }

        .card-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.06);
        }

        .card h2 {
            margin-top: 0;
            font-size: 20px;
            margin-bottom: 14px;
        }

        .summary-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 14px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 18px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
        }

        .summary-item span:first-child {
            color: var(--muted);
        }

        .summary-item .number {
            font-size: 18px;
            font-weight: 700;
        }

        @media (max-width: 1024px) {
            .app {
                grid-template-columns: 1fr;
            }

            .sidebar {
                flex-direction: row;
                align-items: center;
                padding: 20px;
                overflow-x: auto;
                white-space: nowrap;
            }

            .side-menu {
                flex-direction: row;
                display: flex;
            }

            .menu-item {
                flex: 1;
                min-width: 140px;
            }

            .stat-grid,
            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="brand">PharmaCare</div>

            <nav class="side-menu">
                <a class="menu-item active" href="dashboard.php">
                    <span>🏠 Dashboard</span>
                </a>
                <a class="menu-item" href="medicines.php">
                    <span>💊 Medicines</span>
                </a>
                <a class="menu-item" href="notifications.php">
                    <span>🔔 Notifications</span>
                    <span class="badge"><?php echo $outOfStockCount; ?></span>
                </a>
                <a class="menu-item" href="receipts.php">
                    <span>🧾 Receipts</span>
                </a>
            </nav>

            <div class="menu-footer">
                <a class="btn" href="logout.php">Sign out</a>
            </div>
        </aside>

        <main class="main">
            <header class="main-header">
                <div>
                    <h1 class="main-title">Hello, <?php echo $username; ?></h1>
                    <div class="main-subtitle">Here is the latest overview of your pharmacy.</div>
                </div>
            </header>

            <div class="stat-grid">
                <div class="stat-card">
                    <span class="stat-label">Total Medicines</span>
                    <span class="stat-value"><?php echo $medicineCount; ?></span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Total Sales</span>
                    <span class="stat-value"><?php echo $salesCount; ?></span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Active Customers</span>
                    <span class="stat-value"><?php echo $customerCount; ?></span>
                </div>
            </div>

            <div class="card-grid">
                <div class="card">
                    <h2>Stock alerts</h2>
                    <p>Medicines at or below zero stock will appear under notifications.</p>

                    <ul class="summary-list">
                        <li class="summary-item">
                            <span>Out of stock</span>
                            <span class="number"><?php echo $outOfStockCount; ?></span>
                        </li>
                        <li class="summary-item">
                            <span>Medicines in inventory</span>
                            <span class="number"><?php echo $medicineCount; ?></span>
                        </li>
                    </ul>
                </div>

                <div class="card">
                    <h2>Quick access</h2>
                    <div class="summary-list">
                        <div class="summary-item">
                            <span>Create or edit medicines</span>
                            <a class="button" href="medicines.php">Open</a>
                        </div>
                        <div class="summary-item">
                            <span>Review notifications</span>
                            <a class="button" href="notifications.php">View</a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
