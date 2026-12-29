<?php
// 1. GUNAKAN PROTEKSI SESI GURU YANG SUDAH KITA BUAT
include 'auth_guru.php'; 
include '../config/koneksi.php';

// Set zona waktu WITA (Bali/Makassar)
date_default_timezone_set('Asia/Makassar'); 

// Pastikan username diambil dari session yang benar
$username_guru = $_SESSION['guru_username'] ?? ''; 

// 2. AMBIL INFORMASI IDENTITAS GURU
$query_guru_aktif = mysqli_query($conn, 
    "SELECT g.id_guru, g.nama_guru AS nama_clean 
     FROM guru g
     JOIN pengguna p ON g.id_pengguna = p.id_pengguna 
     WHERE p.username = '$username_guru' LIMIT 1"
);
$data_guru = mysqli_fetch_array($query_guru_aktif);
$id_guru_aktif = $data_guru ? $data_guru['id_guru'] : 0;
$nama_guru_aktif = $data_guru ? $data_guru['nama_clean'] : 'Pengajar';

// 3. KUMPULKAN STATISTIK GLOBAL
$query_ambil_kelas = mysqli_query($conn, "SELECT DISTINCT id_kelas FROM jadwal_mengajar WHERE id_guru='$id_guru_aktif'");
$daftar_id_kelas = [];
while($row = mysqli_fetch_array($query_ambil_kelas)){
    $daftar_id_kelas[] = $row['id_kelas'];
}

if(!empty($daftar_id_kelas)){
    $string_id_kelas = implode(',', $daftar_id_kelas);
    $total_siswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM siswa WHERE id_kelas IN ($string_id_kelas)"));
    $total_kelas = count($daftar_id_kelas);
} else {
    $total_siswa = 0; $total_kelas = 0;
}
$total_jadwal = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM jadwal_mengajar WHERE id_guru='$id_guru_aktif'"));

// 4. LOGIKA SMART DASHBOARD & SAPAAN
$hari_inggris = date('l');
$translate_hari = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
$hari_ini = $translate_hari[$hari_inggris];
$tanggal_hari_ini = date('Y-m-d');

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

$query_jadwal_hari_ini = mysqli_query($conn,
    "SELECT j.*, k.nama_kelas, m.nama_mapel
     FROM jadwal_mengajar j
     JOIN kelas k ON j.id_kelas = k.id_kelas
     JOIN mata_pelajaran m ON j.id_mapel = m.id_mapel
     WHERE j.id_guru = '$id_guru_aktif' AND j.hari = '$hari_ini'
     ORDER BY j.jam_mulai ASC"
);

$jadwal_hari_ini = [];
$ada_jadwal = false;
$semua_sudah_absen = true; 

while($row = mysqli_fetch_array($query_jadwal_hari_ini)) {
    $ada_jadwal = true;
    $id_mapel = $row['id_mapel'];
    
    $cek_absen = mysqli_query($conn, "SELECT id_presensi FROM presensi WHERE id_guru='$id_guru_aktif' AND id_mapel='$id_mapel' AND tanggal='$tanggal_hari_ini' LIMIT 1");
    $sudah_absen = (mysqli_num_rows($cek_absen) > 0);
    
    if(!$sudah_absen) { $semua_sudah_absen = false; }
    
    $row['sudah_absen'] = $sudah_absen;
    $jadwal_hari_ini[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Guru | Presensi Siswa</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important; background-attachment: fixed !important; font-family: 'Inter', sans-serif; overflow-x: hidden; position: relative; margin: 0; min-height: 100vh; }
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
        .hero-banner { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-radius: 24px; padding: 35px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 15px 35px rgba(15, 23, 42, 0.25); margin-bottom: 35px; position: relative; overflow: hidden; color: white; }
        .hero-banner::after { content: ''; position: absolute; right: -5%; top: -50%; width: 300px; height: 300px; background: radial-gradient(circle, rgba(0,176,255,0.15) 0%, transparent 60%); border-radius: 50%; pointer-events: none; }
        .hero-banner::before { content: ''; position: absolute; left: 10%; bottom: -30%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(0,176,255,0.1) 0%, transparent 60%); border-radius: 50%; pointer-events: none; }
        .hero-content h2 { font-weight: 800; font-size: 28px; letter-spacing: -0.5px; position: relative; z-index: 2; }
        .hero-content p { font-size: 15px; opacity: 0.9; margin: 0; position: relative; z-index: 2; color: #94a3b8; }
        .hero-clock { background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); padding: 15px 25px; border-radius: 16px; border: 1px solid rgba(255,255,255,0.1); text-align: right; position: relative; z-index: 2; }
        .hero-clock h3 { font-size: 32px;  font-weight: 800; margin: 0 0 5px 0; letter-spacing: 1px; color: #00b0ff;  font-variant-numeric: tabular-nums;  min-width: 140px;  display: inline-block;text-align: right;}
        .hero-clock p { margin: 0; font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; opacity: 0.9; }

        .alert-custom { border-radius: 16px; padding: 16px 25px; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .alert-warning-custom { background: #fffbeb; color: #b45309; border-left: 5px solid #f59e0b; }
        .alert-success-custom { background: #f0fdf4; color: #15803d; border-left: 5px solid #22c55e; }
        .alert-info-custom { background: #eff6ff; color: #1d4ed8; border-left: 5px solid #3b82f6; }
        .card-stat { border-radius: 20px; padding: 25px; color: white; position: relative; overflow: hidden; transition: 0.4s; display: flex; flex-direction: column; justify-content: center; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .card-stat:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }
        .card-stat i.bg-icon { position: absolute; right: -10px; bottom: -10px; font-size: 80px; opacity: 0.15; transform: rotate(-10deg); }
        .bg-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .bg-green { background: linear-gradient(135deg, #10b981, #059669); }
        .bg-orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .section-header { font-weight: 800; color: #0f172a; margin-bottom: 20px; font-size: 18px; display: flex; align-items: center; gap: 10px; }
        .schedule-card { background: rgba(255,255,255,0.85); backdrop-filter: blur(10px); border-radius: 20px; padding: 20px 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; margin-bottom: 15px; transition: 0.3s; }
        .schedule-card:hover { transform: translateY(-3px); border-color: #00b0ff; }
        .sch-time { font-size: 16px; font-weight: 800; color: #00b0ff; background: #eff6ff; padding: 10px 15px; border-radius: 12px; }
        .btn-absen { border-radius: 12px; font-weight: 700; padding: 10px 20px; font-size: 13px; text-decoration: none; display: inline-flex; gap: 8px; }
        .btn-absen-primary { background: #00b0ff; color: white; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.2); }
        .btn-absen-primary:hover { background: #0091ea; color: white; transform: translateY(-2px); }
        .btn-absen-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; pointer-events: none; }
        .menu-card { background: rgba(255, 255, 255, 0.6) !important; border-radius: 20px; padding: 20px; text-align: center; border: 1px solid rgba(255, 255, 255, 0.4); text-decoration: none !important; display: block; transition: 0.3s; }
        .menu-card:hover { background: rgba(255, 255, 255, 0.9) !important; transform: translateY(-5px); border-color: #00b0ff; }
        .sticky-note { background: #fef08a; border-radius: 16px; padding: 20px; border-left: 6px solid #facc15; box-shadow: 0 5px 15px rgba(202, 138, 4, 0.15); margin-bottom: 20px; color: #854d0e; }
        .sticky-header { font-weight: 800; border-bottom: 1px dashed #ca8a04; padding-bottom: 10px; margin-bottom: 15px; font-size: 15px; display: flex; align-items: center; gap: 8px; }
        .sticky-body ul { margin: 0; padding-left: 15px; font-size: 13px; font-weight: 500; }
        .sticky-body li { margin-bottom: 8px; }
        .quote-widget { background: linear-gradient(135deg, #1e293b, #0f172a); border-radius: 20px; padding: 25px; color: white; position: relative; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .quote-widget i { font-size: 40px; color: rgba(255,255,255,0.1); position: absolute; top: 15px; right: 20px; }
        .quote-text { font-size: 14px; font-style: italic; line-height: 1.6; margin-bottom: 15px; position: relative; z-index: 2; font-weight: 300; }
        .quote-author { font-size: 12px; font-weight: 700; color: #00b0ff; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../assets/logo-sekolah.png" alt="Logo Sekolah" class="logo-sidebar" width="70">
    </div>
    <div class="menu-group">
        <a href="dashboard.php" class="active"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="presensi/index.php"><i class="fa-solid fa-clipboard-check"></i> Input Presensi</a>
        <a href="laporan/index.php"><i class="fa-solid fa-file-lines"></i> Laporan Bulanan</a>
        <a href="ubah_password.php"><i class="fa-solid fa-key"></i> Ubah Password</a>
    </div>
    <a href="../auth/logout.php" class="btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout</a>
</div>

<div class="topbar">
    <div class="user-info">
        <i class="fa-regular fa-user me-2"></i>Guru (<?= htmlspecialchars($_SESSION['guru_username'] ?? 'Guru'); ?>)
    </div>
</div>

<div class="content">
    <div class="hero-banner">
        <div class="hero-content">
            <h2 class="mb-2"><i class="fa-solid <?= $icon_sapaan; ?> me-2"></i><?= $sapaan; ?>, <?= htmlspecialchars($nama_guru_aktif); ?>!</h2>
            <p><i class="fa-solid fa-check-circle opacity-50 me-1"></i> Sistem Absensi & Evaluasi Siap Digunakan.</p>
        </div>
        <div class="hero-clock d-none d-md-block">
            <h3 id="jam"><i class="fa-regular fa-clock me-2 opacity-75"></i><?= date('H:i:s'); ?></h3> 
            <p><?= $hari_ini; ?>, <?= date('d M Y'); ?></p>
        </div>
    </div>

    <?php if(!$ada_jadwal): ?>
        <div class="alert-custom alert-info-custom">
            <i class="fa-solid fa-mug-hot fa-lg"></i>
            <div>Anda tidak memiliki jadwal mengajar hari ini. Selamat menyiapkan materi kelas!</div>
        </div>
    <?php elseif($ada_jadwal && !$semua_sudah_absen): ?>
        <div class="alert-custom alert-warning-custom">
            <i class="fa-solid fa-bell-concierge fa-lg fa-shake"></i>
            <div>Perhatian: Ada jadwal kelas hari ini yang <b>belum dilakukan absensi kehadiran siswa.</b></div>
        </div>
    <?php else: ?>
        <div class="alert-custom alert-success-custom">
            <i class="fa-solid fa-circle-check fa-lg"></i>
            <div>Luar biasa! Seluruh tugas presensi siswa Anda untuk hari ini telah selesai dilakukan.</div>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-md-4"><div class="card-stat bg-blue"><i class="fa-solid fa-user-graduate bg-icon"></i><span class="opacity-75">Total Peserta Didik</span><h2 class="fw-bold m-0"><?= $total_siswa; ?> Siswa</h2></div></div>
        <div class="col-md-4"><div class="card-stat bg-green"><i class="fa-solid fa-school-flag bg-icon"></i><span class="opacity-75">Total Ruang Kelas</span><h2 class="fw-bold m-0"><?= $total_kelas; ?> Kelas</h2></div></div>
        <div class="col-md-4"><div class="card-stat bg-orange"><i class="fa-solid fa-calendar-week bg-icon"></i><span class="opacity-75">Total Sesi Mengajar</span><h2 class="fw-bold m-0"><?= $total_jadwal; ?> Sesi</h2></div></div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="section-header"><i class="fa-solid fa-calendar-day text-primary"></i> Jadwal Mengajar Anda Hari Ini</div>
            <?php if($ada_jadwal): foreach($jadwal_hari_ini as $jadwal): ?>
                <div class="schedule-card">
                    <div class="d-flex align-items-center gap-4">
                        <div class="sch-time"><i class="fa-regular fa-clock"></i> <?= substr($jadwal['jam_mulai'],0,5); ?></div>
                        <div class="sch-details"><h5>Kelas <?= htmlspecialchars($jadwal['nama_kelas']); ?></h5><p><i class="fa-solid fa-book-open text-muted me-1"></i> <?= htmlspecialchars($jadwal['nama_mapel']); ?></p></div>
                    </div>
                    <div><?php if($jadwal['sudah_absen']): ?><div class="btn-absen btn-absen-success"><i class="fa-solid fa-check-double"></i> Selesai</div><?php else: ?><a href="presensi/input.php?id_jadwal=<?= $jadwal['id_jadwal']; ?>" class="btn-absen btn-absen-primary"><i class="fa-solid fa-pen-to-square"></i> Presensi</a><?php endif; ?></div>
                </div>
            <?php endforeach; else: ?>
                <div class="schedule-card justify-content-center py-5"><div class="text-center text-muted"><i class="fa-regular fa-calendar-xmark fa-3x mb-3 opacity-50"></i><h5 class="fw-bold">Jadwal Kosong</h5></div></div>
            <?php endif; ?>
            <div class="row g-3 mt-2">
                <div class="col-md-6"><a href="presensi/index.php" class="menu-card shadow-sm"><i class="fa-solid fa-clipboard-check text-success fs-1"></i><h6 class="text-dark fw-bold m-0 mt-3">Lihat Semua Jadwal</h6></a></div>
                <div class="col-md-6"><a href="laporan/index.php" class="menu-card shadow-sm"><i class="fa-solid fa-file-lines text-danger fs-1"></i><h6 class="text-dark fw-bold m-0 mt-3">Rekap Laporan Kelas</h6></a></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sticky-note">
                <div class="sticky-header"><i class="fa-solid fa-thumbtack text-danger"></i> Memo Pribadi</div>
                <div class="sticky-body"><ul><li>Pastikan evaluasi sikap harian terisi.</li><li>Cek ulang presensi sebelum jam pulang.</li><li>Persiapkan bahan Mengajar.</li></ul></div>
            </div>
            <div class="quote-widget shadow-sm">
                <i class="fa-solid fa-quote-right"></i>
                <div class="quote-text">"Tujuan utama dari pendidikan adalah mengubah jendela menjadi pintu."</div>
                <div class="quote-author">- Sydney J. Harris</div>
            </div>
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
    updateClock();

    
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