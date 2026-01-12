<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = $error = '';

// Proses peminjaman buku
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pinjam'])) {
    $buku_id = clean_input($_POST['buku_id']);
    
    // Cek stok buku
    $query_buku = "SELECT jumlah FROM buku WHERE id = $buku_id";
    $result_buku = mysqli_query($conn, $query_buku);
    $buku = mysqli_fetch_assoc($result_buku);
    
    if ($buku['jumlah'] > 0) {
        // Kurangi stok buku
        $update_stok = "UPDATE buku SET jumlah = jumlah - 1 WHERE id = $buku_id";
        mysqli_query($conn, $update_stok);
        
        // Tambah transaksi
        $tanggal_pinjam = date('Y-m-d');
        $query = "INSERT INTO transaksi (user_id, buku_id, tanggal_pinjam, status) 
                  VALUES ($user_id, $buku_id, '$tanggal_pinjam', 'dipinjam')";
        
        if (mysqli_query($conn, $query)) {
            $success = "Buku berhasil dipinjam!";
        } else {
            $error = "Gagal meminjam buku: " . mysqli_error($conn);
        }
    } else {
        $error = "Stok buku tidak tersedia!";
    }
}

// Ambil daftar buku yang tersedia
$buku_tersedia = mysqli_query($conn, 
    "SELECT * FROM buku WHERE jumlah > 0 ORDER BY judul");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Peminjaman Buku</h2>
        
        <?php if ($success): ?>
            <div class="alert success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Pilih Buku yang akan Dipinjam:</label>
                <select name="buku_id" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php while ($buku = mysqli_fetch_assoc($buku_tersedia)): ?>
                        <option value="<?php echo $buku['id']; ?>">
                            <?php echo $buku['judul']; ?> - 
                            <?php echo $buku['pengarang']; ?> 
                            (Stok: <?php echo $buku['jumlah']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Tanggal Pinjam:</label>
                <input type="date" name="tanggal_pinjam" 
                       value="<?php echo date('Y-m-d'); ?>" readonly>
            </div>
            
            <button type="submit" name="pinjam">Pinjam Buku</button>
        </form>
        
        <div style="margin-top: 20px;">
            <a href="../dashboard.php">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>