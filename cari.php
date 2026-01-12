<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$keyword = isset($_GET['keyword']) ? clean_input($_GET['keyword']) : '';
$results = [];

if (!empty($keyword)) {
    $query = "SELECT * FROM buku 
              WHERE judul LIKE '%$keyword%' 
                 OR pengarang LIKE '%$keyword%' 
                 OR penerbit LIKE '%$keyword%'
                 OR isbn LIKE '%$keyword%'
              ORDER BY judul";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        $results = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Buku</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Cari Buku</h2>
        
        <form method="GET" class="search-box">
            <input type="text" name="keyword" 
                   placeholder="Masukkan judul, pengarang, atau penerbit..." 
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit">Cari</button>
        </form>
        
        <?php if (!empty($keyword)): ?>
            <h3>Hasil Pencarian untuk "<?php echo htmlspecialchars($keyword); ?>"</h3>
            
            <?php if (count($results) > 0): ?>
                <div class="table-responsive">
                    <table class="table-crud">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>ISBN</th>
                            <th>Stok</th>
                        </tr>
                        <?php $no = 1; foreach ($results as $buku): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($buku['judul']); ?></td>
                            <td><?php echo htmlspecialchars($buku['pengarang']); ?></td>
                            <td><?php echo htmlspecialchars($buku['penerbit']); ?></td>
                            <td><?php echo $buku['tahun_terbit']; ?></td>
                            <td><?php echo $buku['isbn']; ?></td>
                            <td>
                                <span class="<?php echo $buku['jumlah'] > 0 ? 'status-dikembalikan' : 'status-dipinjam'; ?>">
                                    <?php echo $buku['jumlah']; ?> tersedia
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert info">
                    Tidak ditemukan buku dengan kata kunci "<?php echo htmlspecialchars($keyword); ?>"
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <a href="dashboard.php">← Kembali ke Dashboard</a>
    </div>
</body>
</html>