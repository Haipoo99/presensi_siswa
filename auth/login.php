<?php
session_name("PRESENSI_SDN4_PEMECUTAN");
session_start();

// Pengecekan hanya dilakukan JIKA session sudah ada
if(isset($_SESSION['admin_role']) && $_SESSION['admin_role'] == 'admin'){
    header("Location: ../admin/dashboard.php");
    exit();
} elseif(isset($_SESSION['guru_role']) && $_SESSION['guru_role'] == 'guru'){
    header("Location: ../guru/dashboard.php");
    exit();
}

// Hapus username_terakhir jika user baru pertama kali masuk ke halaman login
if (!isset($_SESSION['gagal'])) {
    unset($_SESSION['username_terakhir']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login Presensi Siswa | SDN 4 Pemecutan</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <style>
       * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body { 
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('../assets/bg-sekolah.jpeg') no-repeat center center fixed !important; 
            background-size: cover !important; 
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        .background-circle { position: absolute; border-radius: 50%; background: linear-gradient(45deg, rgba(37, 99, 235, 0.2), rgba(29, 78, 216, 0.1)); filter: blur(80px); z-index: 1; animation: float 10s infinite alternate; }
        .circle1 { width: 400px; height: 400px; top: -100px; left: -100px; }
        .circle2 { width: 350px; height: 350px; bottom: -100px; right: -50px; animation-delay: -5s; }
        @keyframes float { 0% { transform: translate(0, 0); } 100% { transform: translate(50px, 50px); } }

        .login-box { width: 420px; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); padding: 50px 40px; border-radius: 35px; border: 1px solid rgba(255, 255, 255, 0.1); box-shadow: 0 25px 50px rgba(0,0,0,0.3); color: white; position: relative; z-index: 10; }
        .logo-container { text-align: center; margin-bottom: 20px; }
        .logo-container img { width: 85px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3)); }
        .login-title { text-align: center; font-weight: 800; letter-spacing: 1px; margin-bottom: 5px; font-size: 24px; }
        .login-subtitle { text-align: center; font-size: 13px; color: #94a3b8; margin-bottom: 40px; }
        
        .input-group-custom { position: relative; margin-bottom: 25px; }
        .input-icon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; z-index: 5; }
        
        .form-control { background: rgba(255, 255, 255, 0.07) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; height: 55px; border-radius: 16px; color: white !important; padding-left: 50px; transition: 0.3s; }
        .form-control:focus { background: rgba(255, 255, 255, 0.1) !important; border-color: #3b82f6 !important; box-shadow: 0 0 15px rgba(59, 130, 246, 0.3); }
        
        /* Warna Placeholder Abu Keputihan */
        .form-control::placeholder { color: #cbd5e1 !important; opacity: 1; }
        
        .eye-toggle { position: absolute; right: 18px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94a3b8; font-size: 16px; z-index: 5; transition: 0.2s; }
        .btn-login { height: 55px; border-radius: 16px; font-weight: 700; background: linear-gradient(45deg, #3b82f6, #2563eb); border: none; color: white; transition: 0.3s; }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.4); }
        .footer-text { text-align: center; margin-top: 30px; font-size: 12px; color: #64748b; }

        /* Fix Autofill Background */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            transition: background-color 5000s ease-in-out 0s;
            -webkit-text-fill-color: #ffffff !important;
        }
    </style>
</head>
<body>

    <div class="background-circle circle1"></div>
    <div class="background-circle circle2"></div>

    <div class="login-box">
        <div class="logo-container">
            <img src="../assets/logo-sekolah.png" alt="Logo SDN 4 Pemecutan">
        </div>

        <h2 class="login-title">PRESENSI</h2>
        <p class="login-subtitle">SDN 4 PEMECUTAN</p>

        <form action="proses_login.php" method="POST">
            <div class="input-group-custom">
                <i class="fa-solid fa-user input-icon"></i>
                <input type="text" name="username" class="form-control" placeholder="Username" 
                    value="<?= isset($_SESSION['username_terakhir']) ? htmlspecialchars($_SESSION['username_terakhir']) : ''; ?>" 
                    autocomplete="off" required>
            </div>

            <div class="input-group-custom">
                <i class="fa-solid fa-lock input-icon"></i>
                <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Password" style="padding-right: 45px;" required>
                <i class="fa-regular fa-eye-slash eye-toggle" id="togglePassword"></i>
            </div>

            <button type="submit" class="btn btn-login w-100">
                MASUK KE SISTEM <i class="fa-solid fa-arrow-right-to-bracket ms-2"></i>
            </button>
        </form>

        <div class="footer-text">
            &copy; <?= date('Y'); ?> SDN 4 Pemecutan • Versi 1.0
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash'); this.classList.toggle('fa-eye');
        });

        // Peringatan Login Gagal
        <?php if(isset($_SESSION['gagal'])): ?>
            Swal.fire({
                icon: 'error', title: 'Login Gagal!', text: '<?= $_SESSION['gagal']; ?>',
                confirmButtonColor: '#dc3545', background: '#1e293b', color: '#fff'
            });
        <?php unset($_SESSION['gagal']); endif; ?>

        // NOTIFIKASI SUKSES LOGIN DENGAN GAMBAR (TAMBAHAN INI)
        <?php if(isset($_SESSION['login_sukses'])): ?>
            Swal.fire({
                html: '<?= $_SESSION['login_sukses']; ?>',
                showConfirmButton: true,
                confirmButtonText: 'Lanjutkan',
                confirmButtonColor: '#3b82f6',
                background: '#1e293b',
                color: '#fff',
                timer: 3500, // Otomatis menutup setelah 3.5 detik (bisa dihapus kalau mau manual klik tombol)
                timerProgressBar: true
            }).then((result) => {
                // Setelah popup ditutup atau timer habis, arahkan ke dashboard masing-masing
                window.location.href = "<?= ($_SESSION['admin_role'] ?? '') == 'admin' ? '../admin/dashboard.php' : '../guru/dashboard.php'; ?>";
            });
        <?php unset($_SESSION['login_sukses']); endif; ?>
    </script>
</body>
</html>