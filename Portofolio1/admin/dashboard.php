<?php
session_start();

// Cek login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

require_once '../config/database.php';

// Ambil semua pesan
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $stmt->fetchAll();

// Hitung statistik
$total = count($messages);
$unread = $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'unread'")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Pesan Masuk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: #0a1929;
            font-family: system-ui;
            color: white;
            padding: 2rem;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #1b3b52;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #0f1e2e;
            padding: 1.5rem;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #1b3b52;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #2a6d8c;
        }
        table {
            width: 100%;
            background: #0f1e2e;
            border-radius: 12px;
            border-collapse: collapse;
            overflow: hidden;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #1b3b52;
        }
        th {
            background: #0a1929;
            color: #2a6d8c;
        }
        .status-unread {
            background: #ff4444;
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            font-size: 0.8rem;
        }
        .status-read {
            background: #00c48c;
            padding: 0.2rem 0.5rem;
            border-radius: 6px;
            font-size: 0.8rem;
        }
        .btn {
            padding: 0.3rem 0.6rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.8rem;
        }
        .btn-delete {
            background: #ff4444;
            color: white;
        }
        .logout-btn {
            background: #ff4444;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📬 Pesan Masuk</h1>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $total; ?></div>
                <div>Total Pesan</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $unread; ?></div>
                <div>Belum Dibaca</div>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $msg): ?>
                <tr>
                    <td>#<?php echo $msg['id']; ?></td>
                    <td><?php echo htmlspecialchars($msg['nama']); ?></td>
                    <td><?php echo htmlspecialchars($msg['email']); ?></td>
                    <td><?php echo htmlspecialchars($msg['subjek']); ?></td>
                    <td>
                        <span class="status-<?php echo $msg['status']; ?>">
                            <?php echo $msg['status'] == 'unread' ? 'Belum Dibaca' : 'Sudah Dibaca'; ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                    <td>
                        <a href="view.php?id=<?php echo $msg['id']; ?>" class="btn" style="background:#2a6d8c; color:white;">Lihat</a>
                        <a href="delete.php?id=<?php echo $msg['id']; ?>" class="btn btn-delete" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>