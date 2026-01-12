<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Peminjaman Buku</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Perpustakaan Digital Sekolah</h1>
            <div class="user-info">
                Selamat datang, <?php echo $_SESSION['nama']; ?> 
                (<?php echo $role; ?>) | 
                <a href="logout.php">Logout</a>
            </div>
        </header>
        
        <nav>
            <ul class="menu">
                <?php if ($role == 'admin'): ?>
                    <li><a href="admin/buku.php">Kelola Buku</a></li>
                    <li><a href="admin/anggota.php">Kelola Anggota</a></li>
                    <li><a href="admin/transaksi.php">Transaksi</a></li>
                <?php else: ?>
                    <li><a href="user/pinjam.php">Pinjam Buku</a></li>
                    <li><a href="user/riwayat.php">Riwayat Peminjaman</a></li>
                <?php endif; ?>
                <li><a href="cari.php">Cari Buku</a></li>
            </ul>
        </nav>
        
        <main>
            <h2>Dashboard</h2>
            <div class="stats">
                <?php
                // Statistik
                $total_buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM buku"))['total'];
                $total_pinjam = mysqli_fetch_assoc(mysqli_query($conn, 
                    "SELECT COUNT(*) as total FROM transaksi WHERE status='dipinjam'"))['total'];
                ?>
                <div class="stat-card">
                    <h3>Total Buku</h3>
                    <p><?php echo $total_buku; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Sedang Dipinjam</h3>
                    <p><?php echo $total_pinjam; ?></p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>