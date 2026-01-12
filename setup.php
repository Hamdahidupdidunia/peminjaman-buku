<?php
// setup.php
if (file_exists('config/database.php')) {
    die('Aplikasi sudah terinstall! Hapus file setup.php setelah instalasi selesai.');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $host = $_POST['host'] ?? 'localhost';
    $username = $_POST['username'] ?? 'root';
    $password = $_POST['password'] ?? '';
    $dbname = $_POST['dbname'] ?? 'perpustakaan';
    
    // Koneksi ke MySQL
    $conn = mysqli_connect($host, $username, $password);
    
    if (!$conn) {
        $error = "Koneksi gagal: " . mysqli_connect_error();
    } else {
        // Buat database
        if (mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS `$dbname`")) {
            mysqli_select_db($conn, $dbname);
            
            // Baca file SQL
            $sql = file_get_contents('database_complete.sql');
            
            // Eksekusi perintah SQL
            if (mysqli_multi_query($conn, $sql)) {
                do {
                    // Kosongkan hasil
                    if ($result = mysqli_store_result($conn)) {
                        mysqli_free_result($result);
                    }
                } while (mysqli_next_result($conn));
                
                // Buat file config
                $config_content = "<?php\n";
                $config_content .= "\$host = '$host';\n";
                $config_content .= "\$username = '$username';\n";
                $config_content .= "\$password = '$password';\n";
                $config_content .= "\$database = '$dbname';\n\n";
                $config_content .= "\$conn = mysqli_connect(\$host, \$username, \$password, \$database);\n\n";
                $config_content .= "if (!\$conn) {\n";
                $config_content .= "    die('Koneksi database gagal: ' . mysqli_connect_error());\n";
                $config_content .= "}\n\n";
                $config_content .= "function clean_input(\$data) {\n";
                $config_content .= "    global \$conn;\n";
                $config_content .= "    return htmlspecialchars(mysqli_real_escape_string(\$conn, trim(\$data)));\n";
                $config_content .= "}\n";
                $config_content .= "?>";
                
                // Buat folder config jika belum ada
                if (!is_dir('config')) {
                    mkdir('config', 0755, true);
                }
                
                // Tulis file config
                file_put_contents('config/database.php', $config_content);
                
                $success = true;
            } else {
                $error = "Error saat menjalankan SQL: " . mysqli_error($conn);
            }
        } else {
            $error = "Gagal membuat database: " . mysqli_error($conn);
        }
        
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Setup Aplikasi Peminjaman Buku</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; }
        button { padding: 10px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Setup Aplikasi Peminjaman Buku</h2>
        
        <?php if (isset($success)): ?>
            <div class="success">
                <h3>✅ Setup Berhasil!</h3>
                <p>Database telah dibuat dengan sukses.</p>
                <p><strong>Informasi Login:</strong></p>
                <ul>
                    <li>Admin: username = <code>admin</code>, password = <code>admin123</code></li>
                    <li>User: username = <code>siswa1</code>, password = <code>user123</code></li>
                </ul>
                <p><a href="login.php">Klik di sini untuk login</a></p>
                <p><small><strong>PENTING:</strong> Hapus file setup.php setelah instalasi selesai!</small></p>
            </div>
        <?php else: ?>
            <form method="POST">
                <div class="form-group">
                    <label>Host MySQL:</label>
                    <input type="text" name="host" value="localhost" required>
                </div>
                <div class="form-group">
                    <label>Username MySQL:</label>
                    <input type="text" name="username" value="root" required>
                </div>
                <div class="form-group">
                    <label>Password MySQL:</label>
                    <input type="password" name="password">
                </div>
                <div class="form-group">
                    <label>Nama Database:</label>
                    <input type="text" name="dbname" value="perpustakaan" required>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <button type="submit">Install Database</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>