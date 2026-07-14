<?php
use src\Models\Product;
use src\Repositories\ProductRepository;
use src\Services\ProductService;
use src\Utilities\JsonStorage;

session_start();

require_once __DIR__ . "/../bootstrap.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$storage = new JsonStorage(__DIR__ . "/../storage/medicines.json");
$repository = new ProductRepository($storage);
$service = new ProductService($repository);

$message = '';
$error = '';
$editProduct = null;

if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $editProduct = $service->findById($editId);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $stock = intval($_POST['stock'] ?? 0);
    $expiration = trim($_POST['expiration'] ?? '');

    try {
        if ($action === 'create') {
            $product = new Product($id, $name, $price, $stock, $expiration);

            if ($service->add($product)) {
                $message = 'Medicine added successfully.';
            } else {
                $error = 'Unable to add medicine. Check the ID, price, and stock values.';
            }
        }

        if ($action === 'update') {
            $product = new Product($id, $name, $price, $stock, $expiration);

            if ($service->update($id, $product)) {
                $message = 'Medicine updated successfully.';
            } else {
                $error = 'Unable to update medicine. Record may not exist.';
            }
        }

        if ($action === 'delete') {
            if ($service->delete($id)) {
                $message = 'Medicine deleted successfully.';
            } else {
                $error = 'Unable to delete medicine. Record may not exist.';
            }
        }
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

$products = $service->getAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Medicines</title>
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

        .message {
            padding: 14px 18px;
            background: #d4edda;
            color: #155724;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .error {
            padding: 14px 18px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(16, 24, 40, 0.08);
            padding: 50px;
        }

        .card h2 {
            margin-top: 0;
            color: #212529;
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

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions form,
        .actions a {
            display: inline-block;
        }

        .btn,
        .actions button,
        .actions a {
            padding: 8px 14px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-primary {
            background: #0d6efd;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 10px;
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
                <h1>Medicines</h1>
                <p>Manage your medicine catalog with create, update, and delete actions.</p>
            </div>
            <div>
                <a href="dashboard.php">Back to Dashboard</a>
            </div>
        </div>

        <?php if ($message !== ''): ?>
            <div class="message"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <div class="grid">
            <div class="card">
                <h2>Medicine list</h2>

                <?php if (empty($products)): ?>
                    <div class="no-data">No medicines found.</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Expiration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($product['stock'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($product['expiration'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td class="actions">
                                        <a class="btn btn-secondary" href="medicines.php?edit=<?php echo intval($product['id']); ?>">Edit</a>
                                        <form action="medicines.php" method="POST" onsubmit="return confirm('Delete this medicine?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo intval($product['id']); ?>">
                                            <button type="submit" class="btn btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2><?php echo $editProduct ? 'Edit Medicine' : 'Add Medicine'; ?></h2>
                <form action="medicines.php" method="POST">
                    <input type="hidden" name="action" value="<?php echo $editProduct ? 'update' : 'create'; ?>">
                    <div class="form-group">
                        <label for="id">ID</label>
                        <input id="id" type="number" name="id" value="<?php echo htmlspecialchars($editProduct['id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo $editProduct ? 'readonly' : ''; ?> required>
                    </div>

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($editProduct['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input id="price" type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($editProduct['price'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="stock">Stock</label>
                        <input id="stock" type="number" name="stock" value="<?php echo htmlspecialchars($editProduct['stock'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="expiration">Expiration Date</label>
                        <input id="expiration" type="date" name="expiration" value="<?php echo htmlspecialchars($editProduct['expiration'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    </div>

                    <div class="form-actions">
                        <?php if ($editProduct): ?>
                            <a class="btn btn-secondary" href="medicines.php">Cancel</a>
                        <?php endif; ?>
                        <button type="submit" class="btn btn-primary"><?php echo $editProduct ? 'Save changes' : 'Add medicine'; ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
