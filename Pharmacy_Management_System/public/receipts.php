<?php
session_start();

require_once __DIR__ . "/../bootstrap.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$username = htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipts - Pharmacy Management System</title>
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

        .empty-state {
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
                <h1>Receipts</h1>
                <p>View recent sales receipts and keep track of transactions.</p>
            </div>
            <div>
                <a href="dashboard.php">Back to Dashboard</a>
            </div>
        </div>

        <div class="card">
            <h2>Coming soon</h2>
            <p class="empty-state">This page is ready for receipts history and sales tracking. Add receipt storage when you are ready.</p>
        </div>
    </div>
</body>

</html>
