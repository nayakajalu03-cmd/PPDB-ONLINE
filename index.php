<?php
// index.php (Halaman Login Siswa)

// Redirect ke welcome page jika belum login dan bukan dari form submit
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jika belum login dan bukan dari form submit, redirect ke welcome


// Redirect otomatis jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

include 'includes/db_config.php';

$message = '';

// Proses form login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $identifier = trim($_POST['identifier']);
    $password_input = $_POST['password'];

    // Validasi input
    if (empty($identifier) || empty($password_input)) {
        $message = "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> Harap isi semua field</div>";
    } else {
        // Query mencari user berdasarkan NISN atau Email
        $stmt = $conn->prepare("SELECT id, password FROM pendaftar WHERE nisn = ? OR email = ?");
        $stmt->bind_param("ss", $identifier, $identifier);

        if ($stmt->execute()) {
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Verifikasi Password
                if (password_verify($password_input, $user['password'])) {
                    // LOGIN BERHASIL: SET SESSION dan REDIRECT
                    $_SESSION['user_id'] = $user['id'];
                    
                    // Set remember me cookie jika dicentang
                    if (isset($_POST['remember_me']) && $_POST['remember_me'] == 'on') {
                        setcookie('ppdb_remember_identifier', $identifier, time() + (30 * 24 * 60 * 60), '/'); // 30 hari
                    } else {
                        // Hapus cookie jika tidak dicentang
                        setcookie('ppdb_remember_identifier', '', time() - 3600, '/');
                    }
                    
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $message = "<div class='error-msg'><i class='fas fa-lock'></i> Password yang Anda masukkan salah</div>";
                }
            } else {
                $message = "<div class='error-msg'><i class='fas fa-user-times'></i> NISN atau Email tidak terdaftar</div>";
            }
        } else {
            $message = "<div class='error-msg'><i class='fas fa-exclamation-triangle'></i> Terjadi kesalahan sistem. Silakan coba lagi</div>";
        }
        $stmt->close();
    }
}

// Ambil nilai remember me dari cookie
$remember_identifier = isset($_COOKIE['ppdb_remember_identifier']) ? $_COOKIE['ppdb_remember_identifier'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - PPDB Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Tambahan style untuk remember me yang lebih baik */
        .remember-me {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.9);
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 400;
            font-size: 0.92em;
            padding: 5px;
            border-radius: 6px;
        }

        .remember-me:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #82ccdd;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.3s ease;
        }

        .remember-me input[type="checkbox"]:checked {
            transform: scale(1.1);
        }

        .forgot-password {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.92em;
            padding: 8px 12px;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .forgot-password:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-1px);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Style untuk pesan sukses reset password */
        .reset-success-msg {
            background: linear-gradient(135deg, rgba(120, 224, 143, 0.2), rgba(56, 173, 169, 0.2));
            border: 1px solid rgba(120, 224, 143, 0.3);
            color: white;
            padding: 14px 18px;
            border-radius: 10px;
            text-align: center;
            font-weight: 500;
            backdrop-filter: blur(10px);
            font-size: 0.92em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            animation: fadeInUp 0.5s ease-out;
        }

        /* Back to welcome link */
        .back-to-welcome {
            margin-top: 20px;
            text-align: center;
        }

        .welcome-link {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            font-size: 0.9em;
        }

        .welcome-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateY(-1px);
        }

        /* Animasi untuk elemen form */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container {
            animation: fadeInUp 0.8s ease-out;
        }

        .input-group {
            animation: fadeInUp 0.6s ease-out;
        }

        .input-group:nth-child(1) { animation-delay: 0.1s; }
        .input-group:nth-child(2) { animation-delay: 0.2s; }
        .options-group { animation-delay: 0.3s; }
        .btn-login { animation-delay: 0.4s; }
        .links-section { animation-delay: 0.5s; }

        /* Responsive improvements */
        @media (max-width: 480px) {
            .options-group {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
            }

            .forgot-password {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Header dengan Logo Siswa -->
        <div class="login-header">
            <div class="student-logo">
                <i class="fas fa-user-graduate"></i>
            </div>
            <h1 class="login-title">LOGIN SISWA</h1>
            <p class="login-subtitle">Sistem Penerimaan Peserta Didik Baru</p>
        </div>

        <!-- Pesan Sukses Reset Password -->
        <?php if (isset($_GET['reset']) && $_GET['reset'] == 'success'): ?>
        <div class="reset-success-msg">
            <i class="fas fa-check-circle"></i>
            Password berhasil direset! Silakan login dengan password baru Anda.
        </div>
        <?php endif; ?>

        <!-- Pesan Error/Success -->
        <?php if ($message): ?>
        <div class="login-message">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Form Login -->
        <form action="index.php" method="POST" class="login-form">
            <div class="form-fields">
                <!-- Input Email/NISN -->
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-user"></i> NISN atau Email
                    </label>
                    
                    <input type="text" 
                           name="identifier" 
                           placeholder="contoh: 1234567890 atau email@example.com" 
                           required
                           value="<?php echo isset($_POST['identifier']) ? htmlspecialchars($_POST['identifier']) : htmlspecialchars($remember_identifier); ?>">
                </div>

                <!-- Input Password -->
                <div class="input-group">
                    <label class="input-label">
                        <i class="fas fa-key"></i> Password
                    </label>
                    
                    <input type="password" 
                           name="password" 
                           placeholder="Masukkan password Anda" 
                           required>
                </div>
            </div>

            <!-- Options: Remember me & Forgot password -->
            <div class="login-options">
                <div class="options-group">
                    <label class="remember-me">
                        <input type="checkbox" name="remember_me" <?php echo !empty($remember_identifier) ? 'checked' : (isset($_POST['remember_me']) ? 'checked' : ''); ?>>
                        Ingat Saya
                    </label>
                    <a href="lupa_password.php" class="forgot-password">
                        <i class="fas fa-question-circle"></i>
                        Lupa Password?
                    </a>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="login-action">
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    MASUK KE AKUN
                </button>
            </div>

            <!-- Links Section -->
            <div class="links-section">
                <a href="register.php" class="auth-link">
                    <i class="fas fa-user-plus"></i>
                    Belum punya akun? Daftar Sekarang
                </a>
                
                <a href="admin_index.php" class="auth-link">
                    <i class="fas fa-users-cog"></i>
                    Akses Login Administrator
                </a>
            </div>
        </form>

        <!-- Back to Welcome Page -->
        <div class="back-to-welcome">
            <a href="welcome.php" class="welcome-link">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Halaman Welcome
            </a>
        </div>

        <!-- Info Demo (opsional, bisa dihapus) -->
        <div style="margin-top: 20px; padding: 15px; background: rgba(255, 255, 255, 0.08); border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.1);">
            <p style="color: rgba(255, 255, 255, 0.8); font-size: 0.85em; text-align: center; margin: 0;">
                <strong></strong> Gunakan NISN/Email dan password yang sudah didaftarkan
            </p>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            &copy; 2024 PPDB Online. All rights reserved.
        </div>
    </div>

    <script>
        // JavaScript untuk meningkatkan UX
        document.addEventListener('DOMContentLoaded', function() {
            // Auto focus pada field identifier
            const identifierInput = document.querySelector('input[name="identifier"]');
            if (identifierInput && !identifierInput.value) {
                identifierInput.focus();
            }

            // Tambahkan efek pada tombol
            const loginBtn = document.querySelector('.btn-login');
            if (loginBtn) {
                loginBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });
                
                loginBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            }

            // Validasi form client-side sederhana
            const loginForm = document.querySelector('.login-form');
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    const identifier = document.querySelector('input[name="identifier"]').value.trim();
                    const password = document.querySelector('input[name="password"]').value;
                    
                    if (!identifier) {
                        e.preventDefault();
                        alert('Harap masukkan NISN atau Email');
                        document.querySelector('input[name="identifier"]').focus();
                        return false;
                    }
                    
                    if (!password) {
                        e.preventDefault();
                        alert('Harap masukkan Password');
                        document.querySelector('input[name="password"]').focus();
                        return false;
                    }
                });
            }

            // Animasi untuk input groups
            const inputGroups = document.querySelectorAll('.input-group');
            inputGroups.forEach((group, index) => {
                group.style.animationDelay = (0.1 + (index * 0.1)) + 's';
            });

            // Efek ripple untuk tombol
            const buttons = document.querySelectorAll('.btn-login, .auth-link, .forgot-password, .welcome-link');
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    // Create ripple effect
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = `${size}px`;
                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;
                    ripple.classList.add('ripple');
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Add ripple effect style
            if (!document.querySelector('#ripple-style')) {
                const style = document.createElement('style');
                style.id = 'ripple-style';
                style.textContent = `
                    .ripple {
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        transform: scale(0);
                        animation: ripple-animation 0.6s linear;
                    }
                    
                    @keyframes ripple-animation {
                        to {
                            transform: scale(4);
                            opacity: 0;
                        }
                    }
                `;
                document.head.appendChild(style);
            }
        });

        // Fungsi untuk menampilkan/menyembunyikan password (opsional)
        function togglePasswordVisibility() {
            const passwordInput = document.querySelector('input[name="password"]');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        }
    </script>
</body>
</html>