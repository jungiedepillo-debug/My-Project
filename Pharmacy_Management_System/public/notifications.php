<?php
use src\Utilities\JsonStorage;

session_start();

require_once __DIR__ . "/../bootstrap.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8');

$storage = new JsonStorage(__DIR__ . "/../storage/medicines.json");
$medicines = $storage->read();
$notifications = array_filter($medicines, static fn($item) => isset($item['stock']) && intval($item['stock']) <= 0);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Pharmacy Management System</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            margin: 0;
            padding: 20px;
        }

        .page {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #0d6efd;
        }

        .header a {
            text-decoration: none;
            color: white;
            background: #0d6efd;
            padding: 10px 18px;
            border-radius: 8px;
        }

        .card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(16, 24, 40, 0.08);
            padding: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th,
        table td {
            padding: 12px 10px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }

        table th {
            background: #f8f9fa;
            color: #495057;
        }

        .badge {
            background: #dc3545;
            color: #fff;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 13px;
        }

        .no-data {
            color: #6c757d;
            padding: 18px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="page">
        <div class="header">
            <div>
                <h1>Notifications</h1>
                <p>Out of stock medicines and inventory alerts for <?php echo $username; ?>.</p>
            </div>
            <div>
                <a href="dashboard.php">Back to Dashboard</a>
            </div>
        </div>

        <div class="card">
            <h2>Out of stock medicines</h2>
            <p><span class="badge"><?php echo count($notifications); ?></span> medicine(s) need attention.</p>

            <?php if (empty($notifications)): ?>
                <div class="no-data">Good news! There are no out of stock medicines right now.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Stock</th>
                            <th>Expiration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notifications as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($item['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($item['stock'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($item['expiration'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>
