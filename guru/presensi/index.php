<?php
include '../auth_guru.php'; 
include '../../config/koneksi.php';

// Ambil data guru dari session
$username = $_SESSION['guru_username'];
$getGuru = mysqli_query($conn, 
    "SELECT guru.id_guru, guru.nama_guru 
     FROM guru 
     JOIN pengguna ON guru.id_pengguna = pengguna.id_pengguna 
     WHERE pengguna.username='$username'"
);
$guru_aktif = mysqli_fetch_array($getGuru);
$id_guru = $guru_aktif ? $guru_aktif['id_guru'] : 0;
$nama_guru = $guru_aktif ? $guru_aktif['nama_guru'] : $username;

// 2. LOGIKA FILTER HARI REAL-TIME
$hari_inggris = date('l');
$translate_hari = [
    'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
];
$hari_ini_real = $translate_hari[$hari_inggris];

// Tentukan hari aktif dari URL atau hari ini
$filter_hari = isset($_GET['hari']) ? $_GET['hari'] : $hari_ini_real;

// Cek apakah hari yang sedang dibuka di tab sama dengan hari real-time hari ini
$is_hari_ini = (strtolower($filter_hari) === strtolower($hari_ini_real));

// Tarik jadwal
$jadwal = mysqli_query($conn, 
    "SELECT jadwal_mengajar.*, kelas.nama_kelas, mata_pelajaran.nama_mapel 
     FROM jadwal_mengajar 
     JOIN kelas ON jadwal_mengajar.id_kelas = kelas.id_kelas 
     JOIN mata_pelajaran ON jadwal_mengajar.id_mapel = mata_pelajaran.id_mapel 
     WHERE jadwal_mengajar.id_guru='$id_guru' AND jadwal_mengajar.hari='$filter_hari'
     ORDER BY jadwal_mengajar.jam_mulai ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pilih Jadwal | Dashboard Guru</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        body { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important; background-attachment: fixed !important; font-family: 'Inter', sans-serif; overflow-x: hidden; position: relative; margin: 0; min-height: 100vh; }
        
        body::before { content: ""; position: fixed; width: 500px; height: 500px; background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 70%); border-radius: 50%; top: -150px; right: -100px; z-index: -1; animation: floating 8s infinite alternate ease-in-out; }
        body::after { content: ""; position: fixed; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37, 99, 235, 0.05) 0%, transparent 70%); border-radius: 50%; bottom: -100px; left: 100px; z-index: -1; animation: floating 10s infinite alternate-reverse ease-in-out; }
        @keyframes floating { 0% { transform: translate(0, 0); } 100% { transform: translate(30px, 40px); } }

        .sidebar { width: 240px; height: 100vh; background: #0c1e36; position: fixed; box-shadow: 4px 0 15px rgba(0,0,0,0.05); z-index: 1000; }
        .sidebar-brand { padding: 20px; display: flex; align-items: center; justify-content: center; height: 100px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); }
        .logo-sidebar { width: 70px !important; height: auto !important; }
        .sidebar .menu-group { padding-top: 15px; }
        .sidebar a { display: flex; align-items: center; gap: 15px; color: #6e84a1; padding: 14px 25px; text-decoration: none; font-weight: 500; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { color: white; }
        .sidebar a.active { font-weight: 700; background: transparent; }
        .btn-logout-sidebar { display: flex; align-items: center; gap: 10px; background: #ef4444 !important; color: white !important; margin: 30px 20px; border-radius: 6px; justify-content: center; font-weight: 700 !important; font-size: 14px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); text-decoration: none; }
        .btn-logout-sidebar:hover { background: #dc2626 !important; color: white !important; }
        
        .topbar { margin-left: 240px; background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; height: 65px; display: flex; align-items: center; justify-content: flex-end; padding: 0 40px; box-shadow: 0 4px 12px rgba(12, 30, 54, 0.15); border-left: 1px solid rgba(255, 255, 255, 0.05); position: relative; z-index: 10; }
        .topbar .user-info { color: white; font-size: 13px; font-weight: 500; }
        
        .content { margin-left: 240px; padding: 35px; position: relative; z-index: 2; }
        
        .header-banner { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); padding: 25px 30px; border-radius: 20px; display: flex; gap: 20px; align-items: center; margin-bottom: 25px; border: 1px solid rgba(255, 255, 255, 0.6); box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .icon-circle-blue { width: 60px; height: 60px; background: #00b0ff; color: white; display: flex; align-items: center; justify-content: center; border-radius: 16px; font-size: 24px; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3); }
        
        /* TABS HARI CERDAS */
        .day-tabs { display: flex; gap: 10px; margin-bottom: 20px; overflow-x: auto; padding-bottom: 5px; }
        .day-tab { padding: 10px 25px; border-radius: 12px; font-weight: 700; font-size: 14px; text-decoration: none; transition: 0.3s; border: 1px solid transparent; }
        .day-tab.active { background: #00b0ff; color: white; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3); }
        .day-tab.inactive { background: white; color: #475569; border-color: #cbd5e1; }
        .day-tab.inactive:hover { background: #f1f5f9; border-color: #94a3b8; }
        .badge-today { background: #fde047; color: #854d0e; font-size: 10px; padding: 2px 6px; border-radius: 6px; margin-left: 5px; vertical-align: super; }

        .card-custom { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(255, 255, 255, 0.6); }
        .table-responsive { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; }
        .table thead th { border-bottom: 2px solid #e2e8f0; border-top: none; color: #0f172a; font-weight: 700; font-size: 12px; text-transform: uppercase; padding: 15px 12px; }
        .table tbody td { padding: 16px 12px; font-size: 14px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        
        .badge-jam { background: #e0f2fe; color: #0284c7; padding: 6px 12px; border-radius: 8px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 5px; }
        .btn-buka { background: #00b0ff; color: white; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: 0.3s; box-shadow: 0 4px 10px rgba(0, 176, 255, 0.2); }
        .btn-buka:hover { background: #0091ea; color: white; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0, 176, 255, 0.3); }
        
        .btn-locked { background: #cbd5e1; color: #475569; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; cursor: pointer; }

        .empty-state { text-align: center; padding: 40px; color: #64748b; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../../assets/logo-sekolah.png" alt="Logo Sekolah" class="logo-sidebar">
    </div>
    <div class="menu-group">
        <a href="../dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="index.php" class="active"><i class="fa-solid fa-clipboard-check"></i> Input Presensi</a>
        <a href="../laporan/index.php"><i class="fa-solid fa-file-lines"></i> Laporan Bulanan</a>
        <a href="../ubah_password.php"><i class="fa-solid fa-key"></i> Ubah Password</a>
    </div>
    <a href="../../auth/logout.php" class="btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout</a>
</div>

<div class="topbar">
  <div class="user-info">
        <i class="fa-regular fa-user me-2"></i>Guru (<?= htmlspecialchars($_SESSION['guru_username'] ?? 'Guru'); ?>)
    </div>
</div>

<div class="content">
    <div class="header-banner">
        <div class="icon-circle-blue"><i class="fa-solid fa-calendar-check"></i></div>
        <div>
            <h2 class="m-0 fw-bold" style="color: #0f172a; font-size: 24px;">Pilih Jadwal Presensi</h2>
            <p class="text-muted m-0 small mt-1">Daftar jadwal mengajar Anda telah difilter berdasarkan hari</p>
        </div>
    </div>

    <div class="day-tabs">
        <?php 
        $daftar_hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        foreach($daftar_hari as $hari) {
            $is_active = ($filter_hari == $hari) ? 'active' : 'inactive';
            $is_today_badge = ($hari_ini_real == $hari) ? '<span class="badge-today">Hari Ini</span>' : '';
            echo "<a href='?hari=$hari' class='day-tab $is_active'>$hari $is_today_badge</a>";
        }
        ?>
    </div>

    <div class="card-custom">
        <?php if(isset($_SESSION['sukses'])): ?>
            <div class="alert alert-success fw-bold border-0 shadow-sm mb-4"><i class="fa-solid fa-check-circle me-2"></i><?= $_SESSION['sukses']; ?></div>
        <?php unset($_SESSION['sukses']); endif; ?>
        <?php if(isset($_SESSION['gagal'])): ?>
            <div class="alert alert-danger fw-bold border-0 shadow-sm mb-4"><i class="fa-solid fa-circle-exclamation me-2"></i><?= $_SESSION['gagal']; ?></div>
        <?php unset($_SESSION['gagal']); endif; ?>

        <div class="table-responsive shadow-sm">
            <table class="table align-middle m-0">
                <thead style="background: #f8fafc;">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%">Kelas</th>
                        <th width="40%">Mata Pelajaran</th>
                        <th width="20%">Jam Mengajar</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1; 
                    if(mysqli_num_rows($jadwal) > 0) {
                        while($j = mysqli_fetch_array($jadwal)){ 
                    ?>
                    <tr>
                        <td class="fw-bold text-muted text-center"><?= $no++ ?></td>
                        <td><b style="color: #0f172a;">Kelas <?= htmlspecialchars($j['nama_kelas']); ?></b></td>
                        <td class="fw-medium text-muted"><?= htmlspecialchars($j['nama_mapel']); ?></td>
                        <td><span class="badge-jam"><i class="fa-regular fa-clock"></i> <?= substr($j['jam_mulai'],0,5); ?> - <?= substr($j['jam_selesai'],0,5); ?></span></td>
                        <td class="text-center">
                            <?php if($is_hari_ini) { ?>
                                <!-- Jika hari ini sesuai, tombol aktif -->
                                <a href="input.php?id_jadwal=<?= $j['id_jadwal']; ?>" class="btn-buka">
                                    <i class="fa-solid fa-door-open"></i> Buka Presensi
                                </a>
                            <?php } else { ?>
                                <!-- Jika hari sudah lewat/belum, tombol terkunci dengan SweetAlert -->
                                <button type="button" class="btn-locked" onclick="tampilkanPeringatan('<?= htmlspecialchars($filter_hari); ?>', '<?= htmlspecialchars($hari_ini_real); ?>')">
                                    <i class="fa-solid fa-lock"></i> Terkunci
                                </button>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else { 
                    ?>
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fa-regular fa-calendar-xmark fa-3x mb-3 opacity-50"></i>
                            <h5 class="fw-bold text-dark">Tidak Ada Jadwal</h5>
                            <p class="m-0">Anda tidak memiliki jadwal mengajar pada hari <b><?= $filter_hari; ?></b>.</p>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function tampilkanPeringatan(hariDipilih, hariIni) {
    Swal.fire({
        icon: 'warning',
        title: 'Akses Presensi Dikunci!',
        html: `Anda sedang melihat jadwal hari <b>${hariDipilih}</b>.<br>Hari ini adalah hari <b>${hariIni}</b>.<br><br>Presensi hanya dapat diisi pada hari yang bersangkutan!`,
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#00b0ff'
    });
}
</script>

</body>
</html>