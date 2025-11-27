<?php
// welcome.php
session_start();

// Redirect jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - PPDB Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .bg-bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 8s infinite ease-in-out;
        }

        .bubble-1 { width: 180px; height: 180px; top: 15%; left: 10%; animation-delay: 0s; }
        .bubble-2 { width: 120px; height: 120px; top: 65%; left: 85%; animation-delay: 2s; }
        .bubble-3 { width: 100px; height: 100px; top: 80%; left: 15%; animation-delay: 4s; }
        .bubble-4 { width: 150px; height: 150px; top: 25%; left: 75%; animation-delay: 1s; }
        .bubble-5 { width: 90px; height: 90px; top: 45%; left: 5%; animation-delay: 3s; }
        .bubble-6 { width: 130px; height: 130px; top: 10%; left: 60%; animation-delay: 5s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(180deg); }
        }

        .welcome-container {
            text-align: center;
            color: white;
            max-width: 900px;
            width: 95%;
            padding: 50px 40px;
            position: relative;
            z-index: 1;
        }

        .logo {
            font-size: 5rem;
            color: white;
            margin-bottom: 25px;
            animation: pulse 3s infinite;
            text-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .welcome-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            background: linear-gradient(45deg, #ffffff, #f8f9fa, #e9ecef);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            animation: slideIn 1s ease-out;
            line-height: 1.1;
        }

        .welcome-subtitle {
            font-size: 1.4rem;
            font-weight: 300;
            margin-bottom: 35px;
            opacity: 0.95;
            animation: slideIn 1s ease-out 0.3s both;
            letter-spacing: 0.5px;
        }

        .school-name {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 50px;
            color: #ffd700;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            animation: slideIn 1s ease-out 0.6s both;
            padding: 12px 30px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 50px;
            display: inline-block;
            border: 2px solid rgba(255, 215, 0, 0.3);
        }

        .action-buttons {
            display: flex;
            gap: 25px;
            justify-content: center;
            margin-bottom: 50px;
            animation: slideIn 1s ease-out 0.9s both;
            flex-wrap: wrap;
        }

        .btn {
            padding: 18px 35px;
            border: none;
            border-radius: 50px;
            font-size: 1.15rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
            min-width: 200px;
            min-height: 60px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
            box-shadow: 0 12px 35px rgba(255, 107, 107, 0.4);
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0.1));
            color: white;
            backdrop-filter: blur(15px);
            border: 2px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-8px) scale(1.05);
            box-shadow: 0 20px 45px rgba(255, 107, 107, 0.6);
        }

        .btn:active {
            transform: translateY(-4px) scale(1.02);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.7s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 60px;
            animation: slideIn 1s ease-out 1.2s both;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(20px);
            padding: 30px 25px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .feature-card:hover {
            transform: translateY(-12px) scale(1.03);
            background: rgba(255, 255, 255, 0.18);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            color: #ffd700;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.4s;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .feature-desc {
            font-size: 0.95rem;
            opacity: 0.9;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.95);
        }

        .footer {
            margin-top: 50px;
            font-size: 0.95rem;
            opacity: 0.8;
            animation: slideIn 1s ease-out 1.5s both;
            padding: 15px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Particle effect */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: particle-float 10s infinite linear;
        }

        @keyframes particle-float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Glow effect */
        .glow {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            filter: blur(40px);
            z-index: -1;
            animation: glowMove 15s infinite alternate;
        }

        .glow-1 { top: 10%; left: 10%; animation-delay: 0s; }
        .glow-2 { bottom: 10%; right: 10%; animation-delay: 5s; }

        @keyframes glowMove {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(50px, 30px) scale(1.2); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .welcome-container {
                padding: 40px 25px;
            }

            .logo {
                font-size: 4rem;
            }

            .welcome-title {
                font-size: 2.8rem;
            }

            .welcome-subtitle {
                font-size: 1.2rem;
            }

            .school-name {
                font-size: 1.8rem;
                padding: 10px 25px;
            }

            .action-buttons {
                flex-direction: column;
                align-items: center;
                gap: 20px;
            }

            .btn {
                width: 100%;
                max-width: 280px;
                min-width: auto;
            }

            .features {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .feature-card {
                padding: 25px 20px;
            }
        }

        @media (max-width: 480px) {
            .welcome-container {
                padding: 30px 20px;
            }

            .logo {
                font-size: 3.5rem;
            }

            .welcome-title {
                font-size: 2.2rem;
            }

            .welcome-subtitle {
                font-size: 1.1rem;
            }

            .school-name {
                font-size: 1.5rem;
                margin-bottom: 40px;
            }

            .btn {
                padding: 16px 25px;
                font-size: 1.1rem;
            }

            .feature-card {
                padding: 20px 15px;
            }

            .feature-icon {
                font-size: 2.5rem;
            }

            .feature-title {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation">
        <div class="bg-bubble bubble-1"></div>
        <div class="bg-bubble bubble-2"></div>
        <div class="bg-bubble bubble-3"></div>
        <div class="bg-bubble bubble-4"></div>
        <div class="bg-bubble bubble-5"></div>
        <div class="bg-bubble bubble-6"></div>
    </div>

    <!-- Glow Effects -->
    <div class="glow glow-1"></div>
    <div class="glow glow-2"></div>

    <!-- Particles -->
    <div class="particles" id="particles"></div>

    <div class="welcome-container">
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>
        </div>
        
        <h1 class="welcome-title">SELAMAT DATANG</h1>
        <p class="welcome-subtitle">Siswa Baru Tahun Ajaran 2024/2025</p>
        <div class="school-name">PPDB ONLINE</div>

        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i>
                Login Siswa
            </a>
            <a href="register.php" class="btn btn-secondary">
                <i class="fas fa-user-plus"></i>
                Daftar Sekarang
            </a>
            <a href="admin_index.php" class="btn btn-secondary">
                <i class="fas fa-users-cog"></i>
                Admin Access
            </a>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3 class="feature-title">Pendaftaran Cepat</h3>
                <p class="feature-desc">Proses pendaftaran yang mudah dan cepat secara online dengan interface yang user-friendly</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Aman & Terpercaya</h3>
                <p class="feature-desc">Data Anda terlindungi dengan sistem keamanan terbaik dan enkripsi tingkat tinggi</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="feature-title">24/7 Support</h3>
                <p class="feature-desc">Layanan tersedia kapan saja untuk membantu Anda dengan tim support yang responsif</p>
            </div>
        </div>

        <div class="footer">
            &copy; 2024 PPDB Online. All rights reserved. | Sistem Penerimaan Peserta Didik Baru
        </div>
    </div>

    <script>
        // Create particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 25;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random properties
                const size = Math.random() * 4 + 2;
                const left = Math.random() * 100;
                const animationDuration = Math.random() * 8 + 6;
                const animationDelay = Math.random() * 5;
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.left = `${left}vw`;
                particle.style.animationDuration = `${animationDuration}s`;
                particle.style.animationDelay = `${animationDelay}s`;
                
                particlesContainer.appendChild(particle);
            }
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            
            // Add click effect to buttons
            const buttons = document.querySelectorAll('.btn');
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
                    }, 800);
                });
            });
        });

        // Add ripple effect style
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.8);
                transform: scale(0);
                animation: ripple-animation 0.8s linear;
            }
            
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }

            /* Ensure all buttons have consistent styling */
            a.btn {
                text-decoration: none !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                cursor: pointer !important;
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>