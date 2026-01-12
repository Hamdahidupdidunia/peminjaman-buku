<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Proses pengembalian buku
if (isset($_GET['kembalikan'])) {
    $transaksi_id = clean_input($_GET['kembalikan']);
    
    // Update status transaksi
    $update_query = "UPDATE transaksi 
                     SET status = 'dikembalikan', tanggal_kembali = CURDATE() 
                     WHERE id = $transaksi_id AND user_id = $user_id";
    
    if (mysqli_query($conn, $update_query)) {
        // Tambah stok buku kembali
        $get_buku = "SELECT buku_id FROM transaksi WHERE id = $transaksi_id";
        $result = mysqli_query($conn, $get_buku);
        $data = mysqli_fetch_assoc($result);
        $buku_id = $data['buku_id'];
        
        $update_stok = "UPDATE buku SET jumlah = jumlah + 1 WHERE id = $buku_id";
        mysqli_query($conn, $update_stok);
        
        $success = "Buku berhasil dikembalikan!";
    }
}

// Ambil riwayat peminjaman user
$query = "SELECT t.*, b.judul, b.pengarang 
          FROM transaksi t 
          JOIN buku b ON t.buku_id = b.id 
          WHERE t.user_id = $user_id 
          ORDER BY t.tanggal_pinjam DESC";
$riwayat = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Riwayat Peminjaman Buku</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <table class="table-crud">
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($riwayat)): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['judul']; ?></td>
                <td><?php echo $row['tanggal_pinjam']; ?></td>
                <td>
                    <?php 
                    echo $row['tanggal_kembali'] ? $row['tanggal_kembali'] : '-';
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
                           onclick="return confirm('Kembalikan buku ini?')">
                            Kembalikan
                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
            
            <?php if (mysqli_num_rows($riwayat) == 0): ?>
            <tr>
                <td colspan="6" style="text-align: center;">
                    Belum ada riwayat peminjaman
                </td>
            </tr>
            <?php endif; ?>
        </table>
        
        <a href="../dashboard.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>