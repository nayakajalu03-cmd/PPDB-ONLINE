<?php
// lupa_password.php
include 'includes/db_config.php';

// Cek dan mulai session dengan aman
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$message = '';
$step = isset($_GET['step']) ? $_GET['step'] : 1;

// Step 1: Verifikasi NISN/Email
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['identifier'])) {
    $identifier = trim($_POST['identifier']);
    
    // Cari user berdasarkan NISN atau Email
    $stmt = $conn->prepare("SELECT id, nama, email FROM pendaftar WHERE nisn = ? OR email = ?");
    $stmt->bind_param("ss", $identifier, $identifier);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $_SESSION['reset_user_id'] = $user['id'];
            $_SESSION['reset_user_email'] = $user['email'];
            $_SESSION['reset_user_name'] = $user['nama'];
            
            header("Location: lupa_password.php?step=2");
            exit();
        } else {
            $message = "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> NISN atau Email tidak ditemukan</div>";
        }
    }
    $stmt->close();
}

// Step 2: Reset Password
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['new_password'])) {
    if (!isset($_SESSION['reset_user_id'])) {
        header("Location: lupa_password.php");
        exit();
    }
    
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $user_id = $_SESSION['reset_user_id'];
    
    // Validasi password
    if (empty($new_password) || empty($confirm_password)) {
        $message = "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> Harap isi semua field</div>";
    } elseif ($new_password !== $confirm_password) {
        $message = "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> Password tidak cocok</div>";
    } elseif (strlen($new_password) < 6) {
        $message = "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> Password minimal 6 karakter</div>";
    } else {
        // Hash password baru
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update password di database
        $stmt = $conn->prepare("UPDATE pendaftar SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $user_id);
        
        if ($stmt->execute()) {
            // Hapus session reset
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['reset_user_email']);
            unset($_SESSION['reset_user_name']);
            
            $message = "<div class='success-msg'><i class='fas fa-check-circle'></i> Password berhasil direset! Silakan <a href='index.php' style='color: white; text-decoration: underline;'>login</a> dengan password baru.</div>";
            $step = 3; // Success step
        } else {
            $message = "<div class='error-msg'><i class='fas fa-exclamation-triangle'></i> Gagal mereset password. Silakan coba lagi.</div>";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - PPDB Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .reset-container {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 50px 45px;
            border-radius: 25px;
            box-shadow: 0 25px 50px rgba(74, 105, 189, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.15);
            max-width: 500px;
            width: 90%;
            text-align: center;
            color: white;
            margin: 40px auto;
            position: relative;
            overflow: hidden;
            animation: containerGlow 6s ease-in-out infinite;
        }

        .reset-header {
            margin-bottom: 30px;
        }

        .reset-logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .reset-logo i {
            font-size: 2.5em;
            color: white;
        }

        .reset-title {
            color: white;
            font-size: 2em;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .reset-subtitle {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1em;
            margin-bottom: 20px;
        }

        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: #ff6b6b;
            border-color: #ff6b6b;
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.4);
        }

        .step-label {
            font-size: 0.85em;
            color: rgba(255, 255, 255, 0.7);
        }

        .step.active .step-label {
            color: white;
            font-weight: 600;
        }

        .user-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: left;
        }

        .user-info p {
            margin: 8px 0;
            color: rgba(255, 255, 255, 0.9);
        }

        .user-info strong {
            color: white;
        }

        .back-to-login {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .back-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.06);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateY(-1px);
        }

        .password-requirements {
            text-align: left;
            background: rgba(255, 255, 255, 0.08);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85em;
            color: rgba(255, 255, 255, 0.8);
        }

        .password-requirements ul {
            margin: 10px 0;
            padding-left: 20px;
        }

        .password-requirements li {
            margin-bottom: 5px;
        }

        @media (max-width: 480px) {
            .reset-container {
                padding: 35px 25px;
            }
            
            .reset-logo {
                width: 70px;
                height: 70px;
            }
            
            .reset-logo i {
                font-size: 2em;
            }
            
            .reset-title {
                font-size: 1.7em;
            }
            
            .step-indicator {
                gap: 15px;
            }
            
            .step-circle {
                width: 35px;
                height: 35px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-header">
            <div class="reset-logo">
                <i class="fas fa-key"></i>
            </div>
            <h1 class="reset-title">Reset Password</h1>
            <p class="reset-subtitle">Sistem PPDB Online</p>
        </div>

        <!-- Step Indicator -->
        <div class="step-indicator">
            <div class="step <?php echo $step == 1 ? 'active' : ''; ?>">
                <div class="step-circle">1</div>
                <div class="step-label">Verifikasi</div>
            </div>
            <div class="step <?php echo $step == 2 ? 'active' : ''; ?>">
                <div class="step-circle">2</div>
                <div class="step-label">Reset</div>
            </div>
            <div class="step <?php echo $step == 3 ? 'active' : ''; ?>">
                <div class="step-circle">3</div>
                <div class="step-label">Selesai</div>
            </div>
        </div>

        <!-- Pesan Error/Success -->
        <?php if ($message): ?>
        <div class="login-message">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Step 1: Verifikasi NISN/Email -->
        <?php if ($step == 1): ?>
        <form action="lupa_password.php" method="POST" class="login-form">
            <div class="form-fields">
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-user"></i> Masukkan NISN atau Email
                    </label>
                    <input type="text" 
                           name="identifier" 
                           placeholder="contoh: 1234567890 atau email@example.com" 
                           required
                           value="<?php echo isset($_POST['identifier']) ? htmlspecialchars($_POST['identifier']) : ''; ?>">
                </div>
            </div>

            <div class="login-action">
                <button type="submit" class="btn-login">
                    <i class="fas fa-search"></i>
                    VERIFIKASI AKUN
                </button>
            </div>
        </form>
        <?php endif; ?>

        <!-- Step 2: Reset Password -->
        <?php if ($step == 2 && isset($_SESSION['reset_user_id'])): ?>
        <div class="user-info">
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['reset_user_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['reset_user_email']); ?></p>
        </div>

        <form action="lupa_password.php?step=2" method="POST" class="login-form">
            <div class="password-requirements">
                <strong>Persyaratan Password:</strong>
                <ul>
                    <li>Minimal 6 karakter</li>
                    <li>Pastikan password mudah diingat</li>
                </ul>
            </div>

            <div class="form-fields">
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-lock"></i> Password Baru
                    </label>
                    <input type="password" 
                           name="new_password" 
                           placeholder="Masukkan password baru" 
                           required
                           minlength="6">
                </div>

                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-lock"></i> Konfirmasi Password
                    </label>
                    <input type="password" 
                           name="confirm_password" 
                           placeholder="Ulangi password baru" 
                           required
                           minlength="6">
                </div>
            </div>

            <div class="login-action">
                <button type="submit" class="btn-login">
                    <i class="fas fa-sync-alt"></i>
                    RESET PASSWORD
                </button>
            </div>
        </form>
        <?php endif; ?>

        <!-- Step 3: Success -->
        <?php if ($step == 3): ?>
        <div class="success-content">
            <div class="success-icon" style="font-size: 4em; color: #78e08f; margin-bottom: 20px;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3 style="color: white; margin-bottom: 15px;">Password Berhasil Direset!</h3>
            <p style="color: rgba(255, 255, 255, 0.9); margin-bottom: 25px;">
                Password Anda telah berhasil diubah. Silakan login dengan password baru Anda.
            </p>
        </div>
        <?php endif; ?>

        <!-- Back to Login -->
        <div class="back-to-login">
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Halaman Login
            </a>
        </div>
    </div>
</body>
</html>