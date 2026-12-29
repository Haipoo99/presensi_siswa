<?php

session_name("PRESENSI_SDN4_PEMECUTAN");


include '../config/koneksi.php';

if(!isset($_SESSION['admin_role']) || $_SESSION['admin_role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit();
}


$username_admin = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin';


date_default_timezone_set('Asia/Makassar'); 


$tot_guru = mysqli_num_rows(mysqli_query($conn, "SELECT id_guru FROM guru"));
$tot_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT id_siswa FROM siswa")); 
$tot_kelas = mysqli_num_rows(mysqli_query($conn, "SELECT id_kelas FROM kelas"));
$tot_mapel = mysqli_num_rows(mysqli_query($conn, "SELECT id_mapel FROM mata_pelajaran"));

$hari_inggris = date('l');
$translate_hari = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
$hari_ini = $translate_hari[$hari_inggris];

$jam_sekarang = date('H');
if ($jam_sekarang >= 5 && $jam_sekarang < 11) {
    $sapaan = 'Selamat Pagi'; $icon_sapaan = 'fa-sun text-warning';
} elseif ($jam_sekarang >= 11 && $jam_sekarang < 15) {
    $sapaan = 'Selamat Siang'; $icon_sapaan = 'fa-cloud-sun text-warning';
} elseif ($jam_sekarang >= 15 && $jam_sekarang < 18) {
    $sapaan = 'Selamat Sore'; $icon_sapaan = 'fa-sun text-danger opacity-75';
} else {
    $sapaan = 'Selamat Malam'; $icon_sapaan = 'fa-moon text-light';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Petugas TU | Presensi Siswa</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important;
            background-attachment: fixed !important; font-family: 'Inter', sans-serif;
            overflow-x: hidden; position: relative; margin: 0; min-height: 100vh;
        }

        body::before { content: ""; position: fixed; width: 500px; height: 500px; background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%); border-radius: 50%; top: -150px; right: -100px; z-index: -1; animation: floating 8s infinite alternate ease-in-out; }
        body::after { content: ""; position: fixed; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, transparent 70%); border-radius: 50%; bottom: -100px; left: 100px; z-index: -1; animation: floating 10s infinite alternate-reverse ease-in-out; }
        @keyframes floating { 0% { transform: translate(0, 0); } 100% { transform: translate(30px, 40px); } }

        .sidebar { width: 240px; height: 100vh; background: #0c1e36; position: fixed; padding-top: 0px; box-shadow: 4px 0 15px rgba(0,0,0,0.05); z-index: 1000; }
        .sidebar-brand { padding: 20px; display: flex; align-items: center; justify-content: center; height: 100px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); }
        .logo-sidebar { width: 70px !important; height: auto !important; }
        .sidebar .menu-group { padding-top: 15px; }
        .sidebar a { display: flex; align-items: center; gap: 15px; color: #6e84a1; padding: 14px 25px; text-decoration: none; font-weight: 500; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover { color: #fff; background: rgba(255,255,255,0.02); }
        .sidebar a.active { background: transparent; color: white; font-weight: 700; }
        .btn-logout-sidebar { display: flex; align-items: center; gap: 10px; background: #ef4444 !important; color: white !important; margin: 30px 20px; border-radius: 6px; justify-content: center; font-weight: 700 !important; font-size: 14px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); text-decoration: none; transition: 0.2s; }
        .btn-logout-sidebar:hover { background: #dc2626 !important; }

        .topbar { margin-left: 240px; background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; height: 65px; display: flex; align-items: center; justify-content: flex-end; padding: 0 40px; box-shadow: 0 4px 12px rgba(12, 30, 54, 0.15); position: relative; z-index: 10; }
        .topbar .user-info { color: #ffffff !important; font-size: 13px; font-weight: 500; }
        
        .content { margin-left: 240px; padding: 35px; position: relative; z-index: 2; }

        /* HERO BANNER DENGAN JAM */
        .hero-banner { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-radius: 24px; padding: 35px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 15px 35px rgba(15, 23, 42, 0.25); margin-bottom: 35px; position: relative; overflow: hidden; color: white; }
        .hero-banner::after { content: ''; position: absolute; right: -5%; top: -50%; width: 300px; height: 300px; background: radial-gradient(circle, rgba(0,176,255,0.15) 0%, transparent 60%); border-radius: 50%; pointer-events: none; }
        .hero-banner::before { content: ''; position: absolute; left: 10%; bottom: -30%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(0,176,255,0.1) 0%, transparent 60%); border-radius: 50%; pointer-events: none; }
        
        .hero-content h2 { font-weight: 800; font-size: 28px; letter-spacing: -0.5px; position: relative; z-index: 2; }
        .hero-content p { font-size: 15px; opacity: 0.9; margin: 0; position: relative; z-index: 2; color: #94a3b8; }
        
        .hero-clock { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); padding: 15px 25px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.1); text-align: right; position: relative; z-index: 2; }
        .hero-clock h3 { font-size: 32px; font-weight: 800;  margin: 0 0 5px 0; letter-spacing: 1px; color: #00b0ff; font-variant-numeric: tabular-nums; min-width: 140px; display: inline-block;text-align: right;}
        .hero-clock p { margin: 0; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; opacity: 0.9; }

        /* KARTU STATISTIK */
        .card-stat { border-radius: 20px; padding: 25px; color: white; position: relative; overflow: hidden; transition: 0.4s; display: flex; flex-direction: column; justify-content: center; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .card-stat:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }
        .card-stat i.bg-icon { position: absolute; right: -10px; bottom: -10px; font-size: 80px; opacity: 0.15; transform: rotate(-10deg); }
        
        .bg-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-green { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .bg-pink { background: linear-gradient(135deg, #ec4899, #be185d); }

        .section-header { font-weight: 800; color: #0f172a; margin-top: 20px; margin-bottom: 20px; font-size: 18px; display: flex; align-items: center; gap: 10px; }
        
        /* MENU CARDS PINTASAN */
        .menu-card { background: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(10px); border-radius: 20px; padding: 25px 20px; text-align: center; border: 1px solid rgba(255, 255, 255, 0.6); text-decoration: none !important; display: block; transition: 0.3s; box-shadow: 0 4px 15px rgba(0,0,0,0.03); height: 100%; }
        .menu-card:hover { background: #ffffff !important; transform: translateY(-5px); border-color: #00b0ff; box-shadow: 0 15px 35px rgba(0,176,255,0.1); }
        .menu-card i { font-size: 35px; margin-bottom: 15px; transition: 0.3s; }
        .menu-card:hover i { transform: scale(1.1); }
        .menu-card h6 { color: #1e293b; font-weight: 800; margin: 0 0 5px 0; font-size: 15px; }
        .menu-card p { margin: 0; font-size: 12px; color: #64748b; font-weight: 500; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../assets/logo-sekolah.png" alt="Logo Sekolah" class="logo-sidebar">
    </div>
    <div class="menu-group">
        <a href="dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="guru/index.php"><i class="fa-solid fa-chalkboard-user"></i> Kelola Guru</a>
        <a href="kelas/index.php"><i class="fa-solid fa-school"></i> Kelola Kelas</a>
        <a href="siswa/index.php"><i class="fa-solid fa-users"></i> Kelola Siswa</a>
        <a href="mata_pelajaran/index.php"><i class="fa-solid fa-book"></i> Mata Pelajaran</a>
        <a href="jadwal_mengajar/index.php"><i class="fa-solid fa-calendar-days"></i> Jadwal Mengajar</a>
    </div>
    <a href="../auth/logout.php" class="btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout</a>
</div>

<div class="topbar">
    <div class="user-info">
        <i class="fa-regular fa-user me-2"></i>Petugas TU (<?= htmlspecialchars($username_admin); ?>)
    </div>
</div>

<div class="content">
    
    <div class="hero-banner">
        <div class="hero-content">
            <h2 class="mb-2"><i class="fa-solid <?= $icon_sapaan; ?> me-2"></i><?= $sapaan; ?>, Petugas TU!</h2>
            <p><i class="fa-solid fa-desktop opacity-50 me-1"></i> Selamat datang di Pusat Kendali Manajemen Sekolah.</p>
        </div>
        
        <div class="hero-clock d-none d-md-block">
            <!-- Tambahkan id="jam" di sini -->
            <h3 id="jam"><i class="fa-regular fa-clock me-2 opacity-75"></i><?= date('H:i:s'); ?></h3> 
            <p><?= $hari_ini; ?>, <?= date('d M Y'); ?></p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card-stat bg-blue">
                <i class="fa-solid fa-chalkboard-user bg-icon"></i>
                <span class="opacity-75 font-weight-medium mb-1" style="font-size: 13px;">Total Tenaga Pendidik</span>
                <h2 class="fw-bold m-0"><?= $tot_guru; ?></h2>
                <div class="small mt-1 opacity-75">Guru Aktif Terdaftar</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat bg-green">
                <i class="fa-solid fa-users bg-icon"></i>
                <span class="opacity-75 font-weight-medium mb-1" style="font-size: 13px;">Total Peserta Didik</span>
                <h2 class="fw-bold m-0"><?= $tot_siswa; ?></h2>
                <div class="small mt-1 opacity-75">Siswa Aktif Terdaftar</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat bg-orange">
                <i class="fa-solid fa-school bg-icon"></i>
                <span class="opacity-75 font-weight-medium mb-1" style="font-size: 13px;">Total Ruang Kelas</span>
                <h2 class="fw-bold m-0"><?= $tot_kelas; ?></h2>
                <div class="small mt-1 opacity-75">Rombongan Belajar</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat bg-pink">
                <i class="fa-solid fa-book bg-icon"></i>
                <span class="opacity-75 font-weight-medium mb-1" style="font-size: 13px;">Mata Pelajaran</span>
                <h2 class="fw-bold m-0"><?= $tot_mapel; ?></h2>
                <div class="small mt-1 opacity-75">Kurikulum Pembelajaran</div>
            </div>
        </div>
    </div>

    <div class="section-header">
        <i class="fa-solid fa-bolt text-warning"></i> Akses Navigasi Cepat
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <a href="guru/index.php" class="menu-card">
                <i class="fa-solid fa-chalkboard-user text-primary"></i>
                <h6>Data Guru</h6>
                <p>Atur informasi tenaga pendidik, wali kelas, dan kredensial akses.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="kelas/index.php" class="menu-card">
                <i class="fa-solid fa-school text-success"></i>
                <h6>Manajemen Kelas</h6>
                <p>Tambah, edit, atau sesuaikan penempatan rombongan belajar.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="siswa/index.php" class="menu-card">
                <i class="fa-solid fa-users text-info"></i>
                <h6>Kelola Data Siswa</h6>
                <p>Input master data siswa baru, update NISN, dan manajemen kelas.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="mata_pelajaran/index.php" class="menu-card">
                <i class="fa-solid fa-book text-danger"></i>
                <h6>Daftar Mapel</h6>
                <p>Kelola dan sinkronisasi seluruh mata pelajaran kurikulum.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="jadwal_mengajar/index.php" class="menu-card">
                <i class="fa-solid fa-calendar-days text-warning"></i>
                <h6>Jadwal Mengajar</h6>
                <p>Atur pemetaan jam mengajar guru dengan kelas masing-masing.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="../auth/logout.php" class="menu-card">
                <i class="fa-solid fa-power-off text-secondary"></i>
                <h6>Keluar Sistem</h6>
                <p>Akhiri sesi administrasi untuk mengamankan data sekolah.</p>
            </a>
        </div>
    </div>

</div>

<!-- CDN SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // SCRIPT JAM DIGITAL REAL-TIME
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const jamElement = document.getElementById('jam');
        if (jamElement) {
            jamElement.innerHTML = `<i class="fa-regular fa-clock me-2 opacity-75"></i>${hours}:${minutes}:${seconds}`;
        }
    }
    setInterval(updateClock, 1000);
    updateClock(); // Jalankan langsung saat halaman dimuat

    // CEK APAKAH ADA TANDA LOGIN SUKSES DI BROWSER
    document.addEventListener("DOMContentLoaded", function() {
        let pesanLogin = localStorage.getItem('notif_login');
        if (pesanLogin) {
            localStorage.removeItem('notif_login');

            Swal.fire({
                html: pesanLogin,
                showConfirmButton: true,
                confirmButtonText: 'Lanjutkan',
                confirmButtonColor: '#3b82f6',
                background: '#1e293b',
                color: '#fff',
                timer: 4000,
                timerProgressBar: true
            });
        }
    });
</script>

</body>
</html>