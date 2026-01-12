<?php
// install.php - Setup awal aplikasi

if (file_exists('config/database.php')) {
    die('Aplikasi sudah terinstall! Hapus file install.php setelah setup selesai.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $host = $_POST['host'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $dbname = $_POST['dbname'];
    
    // Coba koneksi database
    $conn = mysqli_connect($host, $username, $password);
    
    if (!$conn) {
        $error = "Koneksi database gagal: " . mysqli_connect_error();
    } else {
        // Buat database
        if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS $dbname")) {
            // Import SQL
            $sql = file_get_contents('database.sql');
            mysqli_select_db($conn, $dbname);
            
            if (mysqli_multi_query($conn, $sql)) {
                // Buat config file
                $config = "<?php
\$host = '$host';
\$username = '$username';
\$password = '$password';
\$database = '$dbname';

\$conn = mysqli_connect(\$host, \$username, \$password, \$database);

if (!\$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
?>";
                
                file_put_contents('config/database.php', $config);
                $success = "Installasi berhasil!";
            } else {
                $error = "Gagal import database: " . mysqli_error($conn);
            }
        } else {
            $error = "Gagal membuat database: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Install Aplikasi Peminjaman Buku</title>
    <style>
        body { font-family: Arial; margin: 50px; }
        .form-group { margin: 15px 0; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 300px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        .success { color: green; background: #d4edda; padding: 10px; border-radius: 5px; }
        .error { color: red; background: #f8d7da; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <h2>Install Aplikasi Peminjaman Buku</h2>
    
    <?php if (isset($success)): ?>
        <div class="success">
            <?php echo $success; ?><br>
            <a href="login.php">Login ke Aplikasi</a><br>
            <small>Hapus file install.php setelah instalasi selesai!</small>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label>Host Database:</label>
                <input type="text" name="host" value="localhost" required>
            </div>
            <div class="form-group">
                <label>Username Database:</label>
                <input type="text" name="username" value="root" required>
            </div>
            <div class="form-group">
                <label>Password Database:</label>
                <input type="password" name="password">
            </div>
            <div class="form-group">
                <label>Nama Database:</label>
                <input type="text" name="dbname" value="perpustakaan" required>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <button type="submit">Install</button>
        </form>
    <?php endif; ?>
</body>
</html>