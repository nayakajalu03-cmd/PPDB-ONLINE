<?php
// dashboard.php
include 'includes/db_config.php';

// Cek dan mulai session dengan aman
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// LOGIKA PENCEGAHAN AKSES (Jika user BELUM login, paksa ke index.php)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$biaya_pendaftaran = 50000;

// --- FUNGSI UPLOAD BUKTI PEMBAYARAN ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['bukti_file'])) {
    $target_dir = "uploads/";
    $file = $_FILES["bukti_file"];
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'png', 'pdf'];
    $max_size = 2097152; // 2MB

    if ($file["size"] > $max_size) {
        $message = "<p class='error-msg'>Ukuran file maksimal 2 MB.</p>";
    } elseif (!in_array($file_extension, $allowed_types)) {
        $message = "<p class='error-msg'>Hanya format JPG, PNG, atau PDF yang diizinkan.</p>";
    } else {
        $unique_filename = time() . "_" . $user_id . "_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $unique_filename;

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            $tanggal = date("Y-m-d H:i:s");
            $status_awal = 'pending';

            $stmt = $conn->prepare("INSERT INTO pembayaran (id_pendaftar, tanggal, jumlah, bukti, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("iisss", $user_id, $tanggal, $biaya_pendaftaran, $unique_filename, $status_awal);

            if ($stmt->execute()) {
                $message = "<p class='success-msg'>Bukti pembayaran berhasil diunggah. Menunggu verifikasi.</p>";
            } else {
                $message = "<p class='error-msg'>Error menyimpan data pembayaran: " . $stmt->error . "</p>";
            }
            $stmt->close();
        } else {
            $message = "<p class='error-msg'>Gagal mengunggah file. Cek izin folder 'uploads/'.</p>";
        }
    }
}

// --- AMBIL DATA SISWA & STATUS TERBARU ---
$query = "SELECT p.*, b.status AS status_pembayaran 
          FROM pendaftar p
          LEFT JOIN pembayaran b ON p.id = b.id_pendaftar
          WHERE p.id = ?
          ORDER BY b.tanggal DESC
          LIMIT 1";

$stmt_data = $conn->prepare($query);
$stmt_data->bind_param("i", $user_id);
$stmt_data->execute();
$result_data = $stmt_data->get_result();
$siswa_data = $result_data->fetch_assoc();
$stmt_data->close();

$status_db = $siswa_data['status_pembayaran'] ?? 'belum_dibayar';

// Logika Tampilan Status
$status_class = '';
$status_text = '';
$status_icon = '';

switch ($status_db) {
    case 'approved':
        $status_text = 'Lunas';
        $status_class = 'status-approved';
        $status_icon = '<i class="fas fa-check-circle"></i>';
        break;
    case 'rejected':
        $status_text = 'Ditolak / Upload ulang';
        $status_class = 'status-rejected';
        $status_icon = '<i class="fas fa-times-circle"></i>';
        break;
    case 'pending':
        $status_text = 'Menunggu Verifikasi';
        $status_class = 'status-pending';
        $status_icon = '<i class="fas fa-clock"></i>';
        break;
    default:
        $status_text = 'Belum Dibayar';
        $status_class = 'status-belum-dibayar';
        $status_icon = '<i class="fas fa-exclamation-triangle"></i>';
        break;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">

    <style>
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .logout-btn {
        background-color: #dc3545;
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
    }

    .welcome-message {
        font-size: 1.1em;
        margin-bottom: 25px;
    }

    .status-section {
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 700;
    }

    .status-approved {
        background-color: #d4edda;
        color: #155724;
        border: 2px solid #c3e6cb;
    }

    .status-rejected {
        background-color: #f8d7da;
        color: #721c24;
        border: 2px solid #f5c6cb;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 2px solid #ffeeba;
    }

    .status-belum-dibayar {
        background-color: #e2e3e5;
        color: #6c757d;
        border: 2px solid #d6d8db;
    }

    .status-section h3 {
        margin-top: 0;
    }

    .status-section span {
        font-size: 1.3em;
        display: block;
        margin-top: 5px;
    }

    .success-msg {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .error-msg {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 15px;
    }
    </style>
</head>

<body>
    <div class="container">
        <div class="dashboard-header">
            <h2>Dashboard PPDB</h2>
            <a href="logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
        </div>

        <p class="welcome-message">Selamat datang,
            **<strong><?php echo htmlspecialchars($siswa_data['nama']); ?></strong>**!</p>

        <?php echo $message; ?>

        <div class="card">
            <h3>Data Diri Pendaftar</h3>
            <p>NISN: **<strong><?php echo htmlspecialchars($siswa_data['nisn']); ?></strong>**</p>
            <p>Email: **<strong><?php echo htmlspecialchars($siswa_data['email']); ?></strong>**</p>
            <p>Asal Sekolah: **<strong><?php echo htmlspecialchars($siswa_data['asal_sekolah']); ?></strong>**</p>
        </div>

        <div class="card status-section <?php echo $status_class; ?>">
            <h3>Status Pembayaran:</h3>
            <span><?php echo $status_icon; ?> <?php echo $status_text; ?></span>
        </div>

        <?php if ($status_db != 'approved'): ?>
        <div class="card upload-section">
            <h4>Upload Bukti Pembayaran</h4>
            <p>Biaya Pendaftaran: **Rp <?php echo number_format($biaya_pendaftaran, 0, ',', '.'); ?>**</p>
            <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="form-ppdb">
                <div class="form-group">
                    <label>Pilih File (JPG/PNG/PDF, maks 2MB):</label>
                    <input type="file" name="bukti_file" required>
                </div>
                <button type="submit" class="btn-submit">Upload Bukti</button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>