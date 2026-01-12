<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Ambil semua transaksi dengan data user dan buku
$query = "SELECT t.*, u.nama as nama_user, b.judul as judul_buku 
          FROM transaksi t 
          JOIN users u ON t.user_id = u.id 
          JOIN buku b ON t.buku_id = b.id 
          ORDER BY t.tanggal_pinjam DESC";
$transaksi = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Kelola Transaksi Peminjaman</h2>
        
        <table class="table-crud">
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($transaksi)): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['nama_user']; ?></td>
                <td><?php echo $row['judul_buku']; ?></td>
                <td><?php echo $row['tanggal_pinjam']; ?></td>
                <td>
                    <?php 
                    echo $row['tanggal_kembali'] ? $row['tanggal_kembali'] : 'Belum dikembalikan';
                    ?>
                </td>
                <td>
                    <span class="status-<?php echo $row['status']; ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if ($row['status'] == 'dipinjam'): ?>
                        <a href="?kembalikan=<?php echo $row['id']; ?>" 
                           onclick="return confirm('Tandai sebagai dikembalikan?')">
                            Tandai Kembali
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <a href="../dashboard.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>