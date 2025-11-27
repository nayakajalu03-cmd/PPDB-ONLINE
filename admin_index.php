<?php
// admin_index.php (Halaman Login Admin)
session_start();

// Redirect jika sudah login
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}

$message = '';

// Proses form login admin
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Validasi input
    if (empty($username) || empty($password)) {
        $message = "<div class='error-msg'><i class='fas fa-exclamation-circle'></i> Harap isi semua field</div>";
    } else {
        // Credential admin
        $admin_username = "admin";
        $admin_password = "admin123";

        // Verifikasi credentials
        if ($username === $admin_username && $password === $admin_password) {
            // Login berhasil
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            $_SESSION['login_time'] = time();
            
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $message = "<div class='error-msg'><i class='fas fa-times-circle'></i> Username atau password salah</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PPDB Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ADMIN LOGIN SPECIFIC STYLES */
        .admin-login-container {
            background: linear-gradient(135deg, rgba(106, 137, 204, 0.15), rgba(74, 105, 189, 0.25));
            backdrop-filter: blur(30px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 50px 40px;
            border-radius: 25px;
            box-shadow: 
                0 25px 50px rgba(74, 105, 189, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            max-width: 450px;
            width: 90%;
            text-align: center;
            color: white;
            margin: auto;
            position: relative;
            overflow: hidden;
        }

        .admin-logo {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
            border: 3px solid rgba(255, 255, 255, 0.3);
            animation: adminLogoFloat 4s ease-in-out infinite;
        }

        @keyframes adminLogoFloat {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg); 
            }
            50% { 
                transform: translateY(-8px) rotate(5deg); 
            }
        }

        .admin-logo i {
            font-size: 2.8em;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .admin-title {
            color: white;
            font-size: 2.2em;
            font-weight: 700;
            margin: 0 0 8px 0;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            letter-spacing: 0.5px;
        }

        .admin-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1em;
            font-weight: 300;
            margin-bottom: 30px;
            letter-spacing: 0.3px;
        }

        .admin-input-group {
            position: relative;
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .admin-input-group:focus-within {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .admin-input-group .icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.2em;
            transition: all 0.3s ease;
            z-index: 2;
        }

        .admin-input-group:focus-within .icon {
            color: white;
            transform: translateY(-50%) scale(1.1);
        }

        .admin-input-group input {
            width: 100%;
            padding: 16px 20px 16px 55px;
            background: transparent;
            border: none;
            color: white;
            font-size: 1.05em;
            outline: none;
            font-weight: 400;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .admin-input-group input::placeholder {
            color: rgba(255, 255, 255, 0.6);
            font-weight: 300;
        }

        .admin-input-label {
            display: block;
            text-align: left;
            color: rgba(255, 255, 255, 0.95);
            font-size: 0.92em;
            font-weight: 500;
            margin-bottom: 10px;
            margin-left: 8px;
        }

        .btn-admin-login {
            width: 100%;
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            padding: 18px;
            border: none;
            border-radius: 15px;
            cursor: pointer;
            font-size: 1.15em;
            font-weight: 600;
            margin-top: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.4);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-admin-login:hover {
            background: linear-gradient(135deg, #ff5252, #e55039);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 107, 107, 0.5);
        }

        .btn-admin-login:active {
            transform: translateY(-1px);
        }

        .admin-credential-hint {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            padding: 15px;
            margin: 25px 0;
            text-align: left;
            font-size: 0.85em;
        }

        .credential-title {
            color: #82ccdd;
            font-weight: 600;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .credential-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .credential-item:last-child {
            border-bottom: none;
        }

        .credential-label {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 400;
        }

        .credential-value {
            color: #78e08f;
            font-weight: 600;
            font-family: 'Courier New', monospace;
            background: rgba(0, 0, 0, 0.2);
            padding: 4px 8px;
            border-radius: 4px;
        }

        .back-to-student {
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
            font-size: 0.9em;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateY(-1px);
        }

        @keyframes adminContainerGlow {
            0%, 100% { 
                box-shadow: 
                    0 25px 50px rgba(74, 105, 189, 0.3),
                    inset 0 1px 0 rgba(255, 255, 255, 0.2);
            }
            50% { 
                box-shadow: 
                    0 30px 60px rgba(74, 105, 189, 0.4),
                    inset 0 1px 0 rgba(255, 255, 255, 0.3);
            }
        }

        .admin-login-container {
            animation: adminContainerGlow 6s ease-in-out infinite;
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .admin-login-container {
                padding: 40px 25px;
            }
            
            .admin-logo {
                width: 80px;
                height: 80px;
            }
            
            .admin-logo i {
                font-size: 2.4em;
            }
            
            .admin-title {
                font-size: 1.9em;
            }
            
            .admin-input-group input {
                padding: 14px 15px 14px 50px;
                font-size: 1em;
            }
            
            .btn-admin-login {
                padding: 16px;
                font-size: 1.1em;
            }
        }
    </style>
</head>
<body>
    <div class="admin-login-container">
        <!-- Header dengan Logo Admin -->
        <div class="login-header">
            <div class="admin-logo">
                <i class="fas fa-user-shield"></i>
            </div>
            <h1 class="admin-title">ADMIN ACCESS</h1>
            <p class="admin-subtitle">Panel Administrasi PPDB Online</p>
        </div>

        <!-- Pesan Error -->
        <?php if ($message): ?>
        <div class="login-message">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <!-- Form Login Admin -->
        <form action="admin_index.php" method="POST" class="login-form">
            <div class="form-fields">
                <!-- Input Username -->
                <div class="admin-input-group">
                    <label class="admin-input-label">
                        <i class="fas fa-user-cog"></i> Username Administrator
                    </label>
                    
                    <input type="text" 
                           name="username" 
                           placeholder="Masukkan username admin" 
                           required
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <!-- Input Password -->
                <div class="admin-input-group">
                    <label class="admin-input-label">
                        <i class="fas fa-key"></i> Password Administrator
                    </label>
                  
                    <input type="password" 
                           name="password" 
                           placeholder="Masukkan password admin" 
                           required>
                </div>
            </div>

            <!-- Credential Hint -->
           
            <!-- Submit Button -->
            <div class="login-action">
                <button type="submit" class="btn-admin-login">
                    <i class="fas fa-sign-in-alt"></i>
                    MASUK SEBAGAI ADMIN
                </button>
            </div>
        </form>

        <!-- Back to Student Login -->
        <div class="back-to-student">
            <a href="index.php" class="back-link">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Login Siswa
            </a>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            &copy; 2024 PPDB Online - Administrator Panel
        </div>
    </div>
</body>
</html>