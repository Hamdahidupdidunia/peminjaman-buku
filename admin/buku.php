<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// CRUD Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['tambah'])) {
        $judul = clean_input($_POST['judul']);
        $pengarang = clean_input($_POST['pengarang']);
        $penerbit = clean_input($_POST['penerbit']);
        $tahun = clean_input($_POST['tahun_terbit']);
        $isbn = clean_input($_POST['isbn']);
        $jumlah = clean_input($_POST['jumlah']);
        
        $query = "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, isbn, jumlah) 
                  VALUES ('$judul', '$pengarang', '$penerbit', '$tahun', '$isbn', '$jumlah')";
        mysqli_query($conn, $query);
    }
    
    if (isset($_POST['edit'])) {
        $id = clean_input($_POST['id']);
        $judul = clean_input($_POST['judul']);
        // ... (similar for other fields)
        $query = "UPDATE buku SET judul='$judul' WHERE id=$id";
        mysqli_query($conn, $query);
    }
    
    if (isset($_GET['hapus'])) {
        $id = clean_input($_GET['hapus']);
        $query = "DELETE FROM buku WHERE id=$id";
        mysqli_query($conn, $query);
    }
}

$buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h2>Kelola Data Buku</h2>
        
        <!-- Form Tambah Buku -->
        <form method="POST" class="form-crud">
            <h3>Tambah Buku Baru</h3>
            <input type="text" name="judul" placeholder="Judul Buku" required>
            <input type="text" name="pengarang" placeholder="Pengarang">
            <input type="text" name="penerbit" placeholder="Penerbit">
            <input type="number" name="tahun_terbit" placeholder="Tahun" min="1900" max="2025">
            <input type="text" name="isbn" placeholder="ISBN">
            <input type="number" name="jumlah" placeholder="Jumlah" min="0" required>
            <button type="submit" name="tambah">Tambah</button>
        </form>
        
        <!-- Tabel Daftar Buku -->
        <table class="table-crud">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
            <?php $no = 1; while($row = mysqli_fetch_assoc($buku)): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row['judul']; ?></td>
                <td><?php echo $row['pengarang']; ?></td>
                <td><?php echo $row['penerbit']; ?></td>
                <td><?php echo $row['tahun_terbit']; ?></td>
                <td><?php echo $row['jumlah']; ?></td>
                <td>
                    <a href="?edit=<?php echo $row['id']; ?>">Edit</a> | 
                    <a href="?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        <a href="../dashboard.php">← Kembali</a>
    </div>
</body>
</html>