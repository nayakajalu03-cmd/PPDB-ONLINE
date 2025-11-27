<?php
// admin_dashboard.php
session_start();

// Cek apakah admin sudah login dengan lebih aman
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_index.php");
    exit();
}

include 'includes/db_config.php';

// Query untuk mendapatkan data pendaftar
$query = "
SELECT 
    p.id, p.nama, p.nisn, p.email, p.asal_sekolah,
    b.id AS pembayaran_id, b.status, b.bukti, b.tanggal
FROM 
    pendaftar p
LEFT JOIN 
    pembayaran b ON p.id = b.id_pendaftar
WHERE 
    b.id IS NULL OR b.id = (
        SELECT id FROM pembayaran 
        WHERE id_pendaftar = p.id 
        ORDER BY tanggal DESC 
        LIMIT 1
    )
ORDER BY 
    p.id DESC;
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PPDB Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid rgba(255, 107, 107, 0.3);
        }

        .admin-welcome {
            font-size: 1.1em;
            color: #4a69bd;
            background: rgba(255, 107, 107, 0.1);
            padding: 15px 20px;
            border-radius: 12px;
            border-left: 5px solid #ff6b6b;
        }

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            border-top: 4px solid #ff6b6b;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5em;
            font-weight: 700;
            color: #ff6b6b;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-weight: 500;
        }

        .login-info {
            font-size: 0.9em;
            color: #666;
            margin-top: 5px;
        }

        .file-link {
            color: var(--primary-color);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            background: rgba(106, 137, 204, 0.1);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .file-link:hover {
            background: rgba(106, 137, 204, 0.2);
            transform: translateY(-1px);
        }

        .action-btn {
            color: var(--primary-dark);
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 6px;
            background: rgba(255, 107, 107, 0.1);
            transition: all 0.3s ease;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .action-btn:hover {
            background: rgba(255, 107, 107, 0.2);
            transform: translateY(-1px);
        }

        .no-file, .no-action {
            color: #999;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="admin-table-container">
        <div class="admin-dashboard-header">
            <div>
                <h2><i class="fas fa-tachometer-alt"></i> Dashboard Administrator</h2>
                <div class="admin-welcome">
                    Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>! 
                    Anda login sebagai Administrator.
                    <div class="login-info">
                        Login sejak: <?php echo date('d/m/Y H:i:s', $_SESSION['login_time']); ?>
                    </div>
                </div>
            </div>
            <div>
                <a href="admin_logout.php" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout Admin
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-number" id="totalPendaftar">0</div>
                <div class="stat-label">Total Pendaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalDiverifikasi">0</div>
                <div class="stat-label">Terverifikasi</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalPending">0</div>
                <div class="stat-label">Menunggu</div>
            </div>
            <div class="stat-card">
                <div class="stat-number" id="totalDitolak">0</div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>NISN</th>
                    <th>Email</th>
                    <th>Asal Sekolah</th>
                    <th>Status Pembayaran</th>
                    <th>Bukti Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalPendaftar = 0;
                $totalDiverifikasi = 0;
                $totalPending = 0;
                $totalDitolak = 0;
                $totalBelumBayar = 0;
                
                if ($result && $result->num_rows > 0) {
                    while ($data = $result->fetch_assoc()): 
                        $totalPendaftar++;
                        $status = $data['status'] ?? 'belum_dibayar';
                        
                        switch($status) {
                            case 'approved': $totalDiverifikasi++; break;
                            case 'pending': $totalPending++; break;
                            case 'rejected': $totalDitolak++; break;
                            default: $totalBelumBayar++; break;
                        }
                ?>
                <tr>
                    <td><?php echo $data['id']; ?></td>
                    <td><?php echo htmlspecialchars($data['nama']); ?></td>
                    <td><?php echo htmlspecialchars($data['nisn']); ?></td>
                    <td><?php echo htmlspecialchars($data['email']); ?></td>
                    <td><?php echo htmlspecialchars($data['asal_sekolah']); ?></td>
                    <td>
                        <?php
                            $status_label = match ($status) {
                                'approved' => 'Lunas',
                                'rejected' => 'Ditolak',
                                'pending' => 'Menunggu',
                                default => 'Belum Bayar',
                            };
                            $status_class = match ($status) {
                                'approved' => 'status-approved',
                                'rejected' => 'status-rejected',
                                'pending' => 'status-pending',
                                default => 'status-belum_dibayar',
                            };
                            echo "<span class='status-badge {$status_class}'>{$status_label}</span>";
                        ?>
                    </td>
                    <td>
                        <?php if ($data['bukti']): ?>
                        <a href="uploads/<?php echo htmlspecialchars($data['bukti']); ?>" target="_blank" class="file-link">
                            <i class="fas fa-file-image"></i> Lihat
                        </a>
                        <?php else: ?>
                        <span class="no-file">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($data['pembayaran_id']): ?>
                        <a href="admin_verifikasi.php?id_pembayaran=<?php echo $data['pembayaran_id']; ?>" class="action-btn">
                            <i class="fas fa-edit"></i> Verifikasi
                        </a>
                        <?php else: ?>
                        <span class="no-action">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php 
                    endwhile;
                } else {
                    echo "<tr><td colspan='8' style='text-align: center; padding: 20px;'>Tidak ada data pendaftar.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Animate statistics counter
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current);
            }, 30);
        }

        // Start counters when page loads
        document.addEventListener('DOMContentLoaded', function() {
            animateCounter(document.getElementById('totalPendaftar'), <?php echo $totalPendaftar; ?>);
            animateCounter(document.getElementById('totalDiverifikasi'), <?php echo $totalDiverifikasi; ?>);
            animateCounter(document.getElementById('totalPending'), <?php echo $totalPending; ?>);
            animateCounter(document.getElementById('totalDitolak'), <?php echo $totalDitolak; ?>);
        });
    </script>
</body>
</html>