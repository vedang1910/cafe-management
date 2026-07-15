<?php
session_start();
include '../config/db.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password_hash FROM users WHERE username = ? AND role = 'admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Admin user not found.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Cafe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f5f5f4;
            display: grid; place-items: center;
            height: 100vh; color: #1c1917;
        }
        .login-box {
            background: #fff; padding: 36px 32px;
            border-radius: 12px; border: 1px solid #e7e5e4;
            width: 100%; max-width: 340px; text-align: center;
        }
        h2 { font-size: 20px; font-weight: 700; margin-bottom: 4px; }
        .sub { font-size: 13px; color: #a8a29e; margin-bottom: 24px; }
        form { display: flex; flex-direction: column; gap: 12px; }
        .fg { text-align: left; }
        .fg label {
            display: block; font-size: 11px; font-weight: 600;
            color: #a8a29e; text-transform: uppercase;
            letter-spacing: 0.5px; margin-bottom: 5px;
        }
        input {
            width: 100%; padding: 11px 14px;
            border: 1px solid #e7e5e4; border-radius: 8px;
            font-size: 14px; font-family: 'Inter', sans-serif;
            color: #1c1917; background: #fafaf9;
            outline: none; transition: border-color 0.15s;
        }
        input:focus { border-color: #a8a29e; }
        button {
            margin-top: 4px; padding: 12px;
            background: #1c1917; color: #fff; border: none;
            border-radius: 8px; cursor: pointer;
            font-size: 14px; font-weight: 600;
            font-family: 'Inter', sans-serif;
            transition: background 0.15s;
        }
        button:hover { background: #44403c; }
        .error {
            color: #dc2626; font-size: 13px;
            background: #fef2f2; padding: 10px;
            border-radius: 8px; border: 1px solid #fecaca;
        }
        @media (max-width: 400px) { .login-box { margin: 16px; } }
    </style>
</head>
<body>
<div class="login-box">
    <h2>Admin Portal</h2>
    <div class="sub">Sign in to your cafe dashboard</div>
    <?php if ($error) echo "<div class='error'>" . htmlspecialchars($error) . "</div>"; ?>
    <form method="POST" action="login.php">
        <div class="fg">
            <label>Username</label>
            <input type="text" name="username" placeholder="Username" required>
        </div>
        <div class="fg">
            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Sign In</button>
    </form>
</div>
</body>
</html>