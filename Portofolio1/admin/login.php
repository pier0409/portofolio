<?php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Ganti dengan username & password yang Anda inginkan
    if ($username === 'admin' && $password === 'prila123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            background: #0a1929;
            font-family: system-ui;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #0f1e2e;
            padding: 2rem;
            border-radius: 20px;
            border: 1px solid #1b3b52;
            width: 350px;
        }
        .login-box h2 {
            color: #2a6d8c;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 0.8rem;
            margin: 0.5rem 0;
            background: #0a1929;
            border: 1px solid #1b3b52;
            border-radius: 10px;
            color: white;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 0.8rem;
            background: #2a6d8c;
            border: none;
            border-radius: 10px;
            color: white;
            cursor: pointer;
            margin-top: 1rem;
        }
        .error {
            color: #ff8888;
            text-align: center;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>