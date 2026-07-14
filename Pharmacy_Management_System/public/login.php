<?php
use src\Auth\Auth;

session_start();

require_once __DIR__ . "/../bootstrap.php";

if (isset($_SESSION["username"])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';
$usernameValue = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usernameValue = trim($_POST["username"] ?? '');
    $password = trim($_POST["password"] ?? '');

    if ($usernameValue === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $auth = new Auth();

            if ($auth->login($usernameValue, $password)) {
                $_SESSION["username"] = $usernameValue;
                header("Location: dashboard.php");
                exit();
            }

            $error = 'Invalid username or password.';
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Management System - Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0d6efd, #20c997);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            width: 350px;
            background: #fff;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .login-box h1 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .login-box p {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        .input-group input:focus {
            outline: none;
            border-color: #0d6efd;
        }

        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #0d6efd;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: .3s;
        }

        .btn:hover {
            background: #0b5ed7;
        }

        .error-message {
            margin-bottom: 15px;
            color: #d9534f;
            text-align: center;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="login-box">

        <h1>💊 Pharmacy</h1>
        <p>Management System</p>

        <?php if ($error !== ''): ?>
            <div class="error-message"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($usernameValue, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Enter Password" required>
            </div>

            <button type="submit" class="btn">
                Login
            </button>

        </form>

        <div class="footer">
            © <?php echo date("Y"); ?> Pharmacy Management System
        </div>

    </div>

</body>

</html>
