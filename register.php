<?php
// register.php
// Asumsi 'includes/db_config.php' sudah berisi koneksi database $conn
include 'includes/db_config.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $alamat = $_POST['alamat'];
    $password = $_POST['password'];

    // 1. Hashing Password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 2. Query INSERT
    $stmt = $conn->prepare("INSERT INTO pendaftar (nama, nisn, jenis_kelamin, asal_sekolah, email, no_hp, alamat, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $nama, $nisn, $jenis_kelamin, $asal_sekolah, $email, $no_hp, $alamat, $hashed_password);

    if ($stmt->execute()) {
        $message = "<p class='success-msg'>Pendaftaran berhasil! Silakan <a href='index.php'>login</a>.</p>";
    } else {
        if ($conn->errno == 1062) {
            $message = "<p class='error-msg'>NISN atau Email sudah terdaftar. Gunakan data lain.</p>";
        } else {
            $message = "<p class='error-msg'>Pendaftaran gagal: " . $stmt->error . "</p>";
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Form Pendaftaran Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Formulir Pendaftaran Siswa Baru</h2>
        <?php echo $message; ?>

        <form action="register.php" method="POST" class="form-ppdb">

            <div class="card">
                <h3><i class="fas fa-user"></i> Data Diri</h3>
                <div class="form-group">
                    <label for="nama">Nama Lengkap:</label>
                    <input type="text" id="nama" name="nama" required>
                </div>

                <div class="form-group">
                    <label for="nisn">NISN:</label>
                    <input type="text" id="nisn" name="nisn" required>
                </div>

                <div class="form-group">
                    <label for="jk">Jenis Kelamin:</label>
                    <select id="jk" name="jenis_kelamin">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-graduation-cap"></i> Pendidikan & Kontak</h3>
                <div class="form-group">
                    <label for="sekolah">Asal Sekolah:</label>
                    <input type="text" id="sekolah" name="asal_sekolah">
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="hp">No HP:</label>
                    <input type="text" id="hp" name="no_hp">
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat:</label>
                    <textarea id="alamat" name="alamat" rows="3"></textarea>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-lock"></i> Akun Login</h3>
                <div class="form-group">
                    <label for="password">Password (untuk login):</label>
                    <input type="password" id="password" name="password" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">Daftar Sekarang</button>
            <p class="login-link">Sudah punya akun? <a href="index.php">Login di sini</a></p>

        </form>
    </div>
</body>

</html>