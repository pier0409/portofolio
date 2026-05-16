<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
$stmt->execute([$id]);
$msg = $stmt->fetch();

if (!$msg) {
    header('Location: dashboard.php');
    exit();
}

// Update status ke read
$pdo->prepare("UPDATE messages SET status = 'read' WHERE id = ?")->execute([$id]);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Pesan</title>
    <style>
        body {
            background: #0a1929;
            font-family: system-ui;
            color: white;
            padding: 2rem;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #0f1e2e;
            border-radius: 20px;
            padding: 2rem;
        }
        .back-btn {
            background: #2a6d8c;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            color: white;
            display: inline-block;
            margin-bottom: 1rem;
        }
        .field {
            margin-bottom: 1rem;
            padding: 1rem;
            background: #0a1929;
            border-radius: 10px;
        }
        .label {
            font-weight: bold;
            color: #2a6d8c;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Kembali</a>
        <h2>Detail Pesan</h2>
        
        <div class="field">
            <div class="label">Nama</div>
            <div><?php echo htmlspecialchars($msg['nama']); ?></div>
        </div>
        
        <div class="field">
            <div class="label">Email</div>
            <div><?php echo htmlspecialchars($msg['email']); ?></div>
        </div>
        
        <div class="field">
            <div class="label">Subjek</div>
            <div><?php echo htmlspecialchars($msg['subjek']); ?></div>
        </div>
        
        <div class="field">
            <div class="label">Pesan</div>
            <div><?php echo nl2br(htmlspecialchars($msg['pesan'])); ?></div>
        </div>
        
        <div class="field">
            <div class="label">IP Address</div>
            <div><?php echo htmlspecialchars($msg['ip_address']); ?></div>
        </div>
        
        <div class="field">
            <div class="label">Dikirim</div>
            <div><?php echo date('d F Y H:i:s', strtotime($msg['created_at'])); ?></div>
        </div>
    </div>
</body>
</html>