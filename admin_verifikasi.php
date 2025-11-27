<?php
// admin_verifikasi.php
include 'includes/db_config.php';

// Cek dan mulai session dengan aman
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inisialisasi variabel $message
$message = '';
$detail = null; // Inisialisasi $detail sebagai null untuk mencegah warning

// 1. Cek apakah ID Pembayaran ada di URL
if (!isset($_GET['id_pembayaran'])) {
    header("Location: admin_index.php");
    exit();
}

$pembayaran_id = $_GET['id_pembayaran'];

// 2. Logika UPDATE Status Pembayaran (Jika Form POST disubmit)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['status_baru'])) {
    $status_baru = $_POST['status_baru'];

    $stmt = $conn->prepare("UPDATE pembayaran SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status_baru, $pembayaran_id);

    if ($stmt->execute()) {
        $message = "<p class='success-msg'>Status pembayaran berhasil diubah menjadi: " . ucfirst($status_baru) . "</p>";
    } else {
        $message = "<p class='error-msg'>Gagal mengubah status: " . $stmt->error . "</p>";
    }
    $stmt->close();

    // Setelah update, ambil ulang data detail untuk menampilkan status terbaru
    // Ini penting agar tampilan langsung update tanpa refresh manual
    $stmt_detail_reget = $conn->prepare("
        SELECT 
            p.nama, p.nisn, 
            b.tanggal, b.jumlah, b.bukti, b.status
        FROM 
            pembayaran b
        JOIN 
            pendaftar p ON b.id_pendaftar = p.id
        WHERE 
            b.id = ?
    ");
    $stmt_detail_reget->bind_param("i", $pembayaran_id);
    $stmt_detail_reget->execute();
    $result_detail_reget = $stmt_detail_reget->get_result();
    if ($result_detail_reget->num_rows === 1) {
        $detail = $result_detail_reget->fetch_assoc();
    }
    $stmt_detail_reget->close();
} else {
    // 3. LOGIKA PENGAMBILAN DETAIL DATA ($detail) - Jika bukan POST
    $query_detail = "
    SELECT 
        p.nama, p.nisn, 
        b.tanggal, b.jumlah, b.bukti, b.status
    FROM 
        pembayaran b
    JOIN 
        pendaftar p ON b.id_pendaftar = p.id
    WHERE 
        b.id = ?
    ";

    $stmt_detail = $conn->prepare($query_detail);
    $stmt_detail->bind_param("i", $pembayaran_id);
    $stmt_detail->execute();
    $result_detail = $stmt_detail->get_result();

    if ($result_detail->num_rows === 1) {
        $detail = $result_detail->fetch_assoc();
    }
    $stmt_detail->close();
}

// END OF PHP LOGIC
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin - Verifikasi Pembayaran</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="CSS/style.css">
    <style>
    /* Gaya khusus untuk tampilan Admin (sama seperti sebelumnya) */
    .detail-box {
        max-width: 800px;
        margin: 50px auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .detail-box h2 {
        color: #4e54c8;
        border-bottom: 2px solid #eef2ff;
        padding-bottom: 15px;
        margin-bottom: 25px;
        font-weight: 700;
    }

    .detail-box .card {
        background-color: #f8faff;
        /* Lighter background for cards */
        border: 1px solid #eef2ff;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
    }

    .detail-box .card h3 {
        color: #5d66e7;
        /* Primary color variant */
        font-size: 1.3em;
        margin-top: 0;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e0e8f0;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    .detail-table td {
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .detail-table td:first-child {
        font-weight: 600;
        width: 150px;
        color: #666;
    }

    .detail-table tr:last-child td {
        border-bottom: none;
    }

    /* Status Badges (dari admin_index.php) */
    .status-badge {
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.85em;
        text-align: center;
        display: inline-block;
    }

    .status-approved {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .status-rejected {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }

    .status-belum_dibayar {
        background-color: #e2e3e5;
        color: #6c757d;
        border: 1px solid #d6d8db;
    }

    /* Form Status */
    .form-status select {
        padding: 10px;
        border-radius: 5px;
        border: 1px solid #ccc;
        margin-right: 10px;
        min-width: 180px;
    }

    .form-status button {
        background-color: #4e54c8;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }

    .form-status button:hover {
        background-color: #5d66e7;
    }

    /* Message (Success/Error) */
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

    /* --- CSS untuk Gambar Bukti Pembayaran --- */
    .bukti-container {
        margin-top: 15px;
    }

    .bukti-img {
        max-width: 100%;
        /* Memastikan gambar tidak melebihi lebar kontainer (card) */
        max-height: 400px;
        /* Batasi tinggi maksimum gambar */
        height: auto;
        /* Memastikan gambar mempertahankan rasio aspeknya */
        display: block;
        /* Menghapus spasi di bawah gambar */
        margin-top: 15px;
        border: 1px solid #eee;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    }

    .bukti-link {
        display: inline-flex;
        /* Agar ikon dan teks sejajar */
        align-items: center;
        text-decoration: none;
        color: #4e54c8;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .bukti-link i {
        margin-right: 5px;
    }

    .file-info {
        font-style: italic;
        color: #666;
        font-size: 0.9em;
        margin-top: 10px;
    }
    </style>
</head>

<body>
    <div class="detail-box">
        <h2>Verifikasi Pembayaran</h2>
        <p><a href="admin_index.php" style="text-decoration: none; color: #4e54c8; font-weight: 600;"><i
                    class="fas fa-arrow-left"></i> Kembali ke Daftar Pendaftar</a></p>

        <?php echo $message; ?>

        <?php if ($detail): ?>
        <div class="card">
            <h3>Detail Transaksi</h3>
            <table class="detail-table">
                <tr>
                    <td>Nama Pendaftar</td>
                    <td><?php echo htmlspecialchars($detail['nama']); ?></td>
                </tr>
                <tr>
                    <td>NISN</td>
                    <td><?php echo htmlspecialchars($detail['nisn']); ?></td>
                </tr>
                <tr>
                    <td>Tanggal Bayar</td>
                    <td><?php echo htmlspecialchars($detail['tanggal']); ?></td>
                </tr>
                <tr>
                    <td>Jumlah</td>
                    <td>**Rp <?php echo number_format($detail['jumlah'], 0, ',', '.'); ?>**</td>
                </tr>
                <tr>
                    <td>Status Saat Ini</td>
                    <td><span
                            class='status-badge <?php echo htmlspecialchars($detail['status']); ?>'>**<?php echo ucfirst(htmlspecialchars($detail['status'])); ?>**</span>
                    </td>
                </tr>
            </table>
        </div>

        <div class="card">
            <h3>Bukti Pembayaran</h3>
            <?php if ($detail['bukti']): ?>
            <?php $ext = pathinfo($detail['bukti'], PATHINFO_EXTENSION); ?>
            <div class="bukti-container">
                <a href="uploads/<?php echo htmlspecialchars($detail['bukti']); ?>" target="_blank" class="bukti-link">
                    <i class="fas fa-external-link-alt"></i> Buka File <?php echo strtoupper($ext); ?>
                </a>

                <?php if (in_array($ext, ['jpg', 'png', 'jpeg'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($detail['bukti']); ?>" class="bukti-img"
                    alt="Bukti Pembayaran">
                <?php else: /* Untuk PDF atau file lain, tampilkan pesan */ ?>
                <p class="file-info">File adalah <?php echo strtoupper($ext); ?>. Klik "Buka File" untuk melihat di tab
                    baru.</p>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <p>Bukti tidak tersedia.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>Ubah Status Verifikasi</h3>
            <form action="admin_verifikasi.php?id_pembayaran=<?php echo $pembayaran_id; ?>" method="POST"
                class="form-status">
                <select name="status_baru">
                    <option value="pending" <?php if ($detail['status'] == 'pending') echo 'selected'; ?>>Menunggu
                        (Pending)</option>
                    <option value="approved" <?php if ($detail['status'] == 'approved') echo 'selected'; ?>>disetujui
                        (Approved)</option>
                    <option value="rejected" <?php if ($detail['status'] == 'rejected') echo 'selected'; ?>>Ditolak
                        (Rejected)</option>
                </select>
                <button type="submit" class="btn-submit">Simpan Status</button>
            </form>
        </div>

        <?php else: ?>
        <div class='card'>
            <p class='error-msg'>Detail pembayaran tidak dapat dimuat. ID Pembayaran tidak valid atau data tidak
                ditemukan.</p>
        </div>
        <?php endif; ?>
    </div>
</body>

</html>