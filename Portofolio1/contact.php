<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak · Prila Fathur Rizqi</title>
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Tambahan style untuk alert dan preview */
        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            animation: slideIn 0.3s ease-out;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-success {
            background: #0d3b2e;
            border: 1px solid #00c48c;
            color: #00c48c;
        }
        .alert-error {
            background: #3b1e1e;
            border: 1px solid #ff4444;
            color: #ff8888;
        }
        .data-preview {
            margin-top: 2rem;
            padding: 1.5rem;
            background: #0a1929;
            border-radius: 12px;
            border-left: 4px solid #2a6d8c;
        }
        .data-item {
            margin-bottom: 0.8rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #1b3b52;
        }
        .data-label {
            font-weight: bold;
            color: #b6cee8;
            display: inline-block;
            width: 100px;
        }
        .data-value {
            color: white;
        }
        .error-list {
            color: #ff8888;
            margin-bottom: 1rem;
            padding-left: 1.5rem;
        }
        .close-alert {
            float: right;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.html" class="nav-logo"><img src="images/logo.png" alt="Logo" class="logo-img"></a>
            <ul class="nav-menu">
                <li><a href="index.html" class="nav-link">Beranda</a></li>
                <li><a href="about.html" class="nav-link">Tentang</a></li>
                <li><a href="projects.html" class="nav-link">Proyek</a></li>
                <li><a href="contact.php" class="nav-link active">Kontak</a></li>
            </ul>
            <a href="contact.php" class="nav-btn">Hire Me</a>
        </div>
    </nav>

    <div class="wrapper">
        <h1>📬 Hubungi Saya</h1>
        <p style="margin-bottom: 2rem;">Tertarik untuk berkolaborasi? Silakan hubungi saya melalui form di bawah ini.</p>

        <?php
        // Tampilkan pesan error jika ada
        if (isset($_SESSION['form_errors']) && !empty($_SESSION['form_errors'])) {
            echo '<div class="alert alert-error">
                    <span class="close-alert" onclick="this.parentElement.style.display=\'none\'">&times;</span>
                    <strong>❌ Gagal mengirim pesan:</strong><br>';
            foreach ($_SESSION['form_errors'] as $error) {
                echo '• ' . htmlspecialchars($error) . '<br>';
            }
            echo '</div>';
            unset($_SESSION['form_errors']);
        }
        
        // Tampilkan pesan sukses
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success">
                    <span class="close-alert" onclick="this.parentElement.style.display=\'none\'">&times;</span>
                    ✅ ' . htmlspecialchars($_SESSION['success_message']) . '
                  </div>';
            unset($_SESSION['success_message']);
        }
        
        // Tampilkan preview data yang baru dikirim
        if (isset($_SESSION['success_data']) && !empty($_SESSION['success_data'])) {
            $data = $_SESSION['success_data'];
            echo '<div class="data-preview">
                    <h3>✅ Data Pesan Terkirim</h3>
                    <div class="data-item">
                        <span class="data-label">Nama:</span>
                        <span class="data-value">' . htmlspecialchars($data['nama']) . '</span>
                    </div>
                    <div class="data-item">
                        <span class="data-label">Email:</span>
                        <span class="data-value">' . htmlspecialchars($data['email']) . '</span>
                    </div>
                    <div class="data-item">
                        <span class="data-label">Subjek:</span>
                        <span class="data-value">' . htmlspecialchars($data['subjek']) . '</span>
                    </div>
                    <div class="data-item">
                        <span class="data-label">Pesan:</span>
                        <span class="data-value">' . nl2br(htmlspecialchars($data['pesan'])) . '</span>
                    </div>
                    <div class="data-item">
                        <span class="data-label">Waktu:</span>
                        <span class="data-value">' . htmlspecialchars($data['tanggal']) . '</span>
                    </div>
                  </div>';
            unset($_SESSION['success_data']);
        }
        ?>

        <div class="contact-wrapper">
            <div class="contact-info">
                <h2>Informasi Kontak</h2>
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <div><strong>Email</strong><br>f47hurr12q1@gmail.com</div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">📱</div>
                    <div><strong>WhatsApp</strong><br>+62 831 0052 7421</div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div><strong>Lokasi</strong><br>Jakarta, Indonesia</div>
                </div>
            </div>

            <div class="contact-form">
                <h2>Kirim Pesan</h2>
                <form action="process_contact.php" method="POST">
                    <div class="form-group">
                        <label>Nama Lengkap <span style="color: #ff4444;">*</span></label>
                        <input type="text" name="nama" placeholder="Masukkan nama Anda" required
                               value="<?php echo isset($_SESSION['old_nama']) ? htmlspecialchars($_SESSION['old_nama']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email <span style="color: #ff4444;">*</span></label>
                        <input type="email" name="email" placeholder="email@anda.com" required
                               value="<?php echo isset($_SESSION['old_email']) ? htmlspecialchars($_SESSION['old_email']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Subjek</label>
                        <input type="text" name="subjek" placeholder="Subjek pesan"
                               value="<?php echo isset($_SESSION['old_subjek']) ? htmlspecialchars($_SESSION['old_subjek']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Pesan <span style="color: #ff4444;">*</span></label>
                        <textarea name="pesan" rows="5" placeholder="Tulis pesan Anda di sini..." required><?php 
                            echo isset($_SESSION['old_pesan']) ? htmlspecialchars($_SESSION['old_pesan']) : ''; 
                        ?></textarea>
                    </div>
                    <button type="submit" class="btn" style="width: 100%;">Kirim Pesan →</button>
                </form>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-social">
                <a href="https://www.instagram.com/pier_pril" target="_blank">Instagram</a>
                <a href="https://x.com/pier_pril" target="_blank">Twitter</a>
                <a href="https://github.com/prila821" target="_blank">GitHub</a>
            </div>
            <div class="footer-copyright">
                <p>© 2026 Prila Fathur Rizqi · Mahasiswa & Freelancer</p>
            </div>
        </div>
    </footer>
    
    <?php
    // Hapus data lama dari session
    unset($_SESSION['old_nama']);
    unset($_SESSION['old_email']);
    unset($_SESSION['old_subjek']);
    unset($_SESSION['old_pesan']);
    ?>
</body>
</html>