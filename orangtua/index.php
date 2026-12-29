<?php
session_start();
include '../config/koneksi.php';

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$data = null;

if(isset($_GET['cari']) && $cari != ''){
    // Query SQL dikunci mati hanya mencari berdasarkan NISN secara akurat
    $data = mysqli_query($conn,
        "SELECT siswa.*, kelas.nama_kelas
         FROM siswa
         JOIN kelas ON siswa.id_kelas = kelas.id_kelas
         WHERE siswa.nisn = '$cari'"
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Portal Informasi Siswa | SDN 4 Pemecutan</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body {
            /* MENGGUNAKAN bg-sekolah.jpeg SEBAGAI BACKGROUND UTAMA DENGAN OVERLAY GELAP */
            background: linear-gradient(135deg, rgba(12, 30, 54, 0.85) 0%, rgba(15, 23, 42, 0.9) 100%), 
                        url('../assets/bg-sekolah.jpeg') !important;
            background-size: cover !important;
            background-position: center !important;
            background-attachment: fixed !important;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            -webkit-font-smoothing: antialiased;
        }

        /* Floating Circles Background */
        body::before {
            content: ""; position: fixed; width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
            border-radius: 50%; top: -150px; left: -100px; z-index: -1;
            animation: floating 8s infinite alternate ease-in-out;
        }

        body::after {
            content: ""; position: fixed; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(0, 176, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%; bottom: -100px; right: -50px; z-index: -1;
            animation: floating 10s infinite alternate-reverse ease-in-out;
        }

        @keyframes floating {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 40px); }
        }

        .main-container {
            max-width: 850px;
            margin: 60px auto;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        /* Header Logo & Title */
        .header-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .school-logo {
            width: 100px;
            height: auto;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));
        }

        .header-section h1 {
            font-weight: 800;
            color: #ffffff;
            font-size: 32px;
            letter-spacing: -1px;
            margin-bottom: 5px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .header-section p {
            color: #cbd5e1;
            font-size: 15px;
            font-weight: 500;
        }

        /* Glassmorphism Cards */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
            transition: 0.3s;
        }

        /* Search Input Form */
        .search-wrapper { position: relative; }
        .input-icon {
            position: absolute;
            left: 22px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 20px;
            z-index: 5;
        }

        .search-input {
            height: 65px;
            border-radius: 18px;
            border: 2px solid #e2e8f0;
            padding-left: 60px;
            font-size: 16px;
            color: #1e293b;
            font-weight: 500;
            transition: 0.3s;
            background: #ffffff;
        }

        .search-input:focus {
            border-color: #00b0ff;
            box-shadow: 0 0 0 4px rgba(0, 176, 255, 0.15);
            outline: none;
        }

        .search-input::placeholder { color: #94a3b8; }

        .btn-search {
            height: 65px;
            border-radius: 18px;
            background: #00b0ff;
            color: white;
            border: none;
            font-weight: 700;
            font-size: 16px;
            transition: 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3);
        }

        .btn-search:hover {
            background: #0091ea;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 176, 255, 0.4);
            color: white;
        }

        /* Result Card Styling */
        .result-card:hover { transform: translateY(-5px); box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25); }
        
        .profile-avatar {
            width: 85px; height: 85px;
            border-radius: 22px;
            background: linear-gradient(135deg, #00b0ff, #0077e6);
            display: flex; justify-content: center; align-items: center;
            color: white; font-size: 32px;
            box-shadow: 0 10px 20px rgba(0, 176, 255, 0.3);
        }

        .badge-kelas {
            background: #e0e7ff; color: #4f46e5;
            padding: 8px 16px; border-radius: 12px;
            font-weight: 700; font-size: 13px;
            display: inline-block; border: 1px solid #c7d2fe;
        }

        .info-label-group { margin-bottom: 12px; }
        .info-label-group i { width: 22px; color: #94a3b8; }
        .info-label-group span { color: #1e293b; font-weight: 600; font-size: 14.5px; }

        .btn-detail {
            background: #f8fafc; color: #0077e6; border: 2px solid #e0e7ff;
            padding: 12px 20px; border-radius: 14px; font-weight: 700;
            transition: 0.3s; text-decoration: none; display: flex;
            align-items: center; justify-content: center; gap: 8px; font-size: 14px;
        }
        .btn-detail:hover { background: #00b0ff; color: white; border-color: #00b0ff; }

        /* Empty States */
        .empty-state { text-align: center; padding: 40px 20px; }
        .empty-state i { font-size: 70px; color: #cbd5e1; margin-bottom: 20px; }
        .empty-state h3 { font-weight: 800; color: #334155; font-size: 22px; margin-bottom: 8px; }
        .empty-state p { color: #64748b; font-size: 14px; }
    </style>
</head>
<body>

<div class="main-container">
    <div class="header-section">
        <img src="../assets/logo-sekolah.png" alt="Logo SDN 4 Pemecutan" class="school-logo">
        <h1>Portal Informasi Siswa</h1>
        <p>Informasi kehadiran dan evaluasi siswa</p>
    </div>

    <div class="glass-card">
        <form method="GET">
            <div class="row g-3">
                <div class="col-md-9 search-wrapper">
                    <i class="fa-solid fa-id-card input-icon"></i>
                    <input type="text" name="cari" class="form-control search-input" 
                           placeholder="Masukkan 10 digit NISN Anak Didik..." 
                           inputmode="numeric" pattern="[0-9]*" 
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           value="<?= htmlspecialchars($cari); ?>" required autocomplete="off">
                </div>
                <div class="col-md-3">
                    <button class="btn-search" type="submit">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari Data
                    </button>
                </div>
            </div>
        </form>
    </div>

    <?php
    if(isset($_GET['cari']) && $cari != ''){
        if(mysqli_num_rows($data) > 0){
            while($d = mysqli_fetch_array($data)){
    ?>
            <div class="glass-card result-card">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-4 mb-md-0">
                        <div class="profile-avatar mx-auto">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <div class="mt-3">
                            <span class="badge-kelas">Kelas <?= htmlspecialchars($d['nama_kelas']); ?></span>
                        </div>
                    </div>
                    
                    <div class="col-md-6 border-start ps-md-4">
                        <h4 class="fw-bold mb-1 text-dark" style="font-size: 20px;"><?= htmlspecialchars($d['nama_siswa']); ?></h4>
                        <p class="text-muted small mb-3">NISN: <strong class="text-primary"><?= htmlspecialchars($d['nisn']); ?></strong></p>
                        
                        <div class="info-label-group">
                            <i class="fa-solid fa-venus-mars"></i>
                            <span><?= htmlspecialchars($d['jenis_kelamin']); ?></span>
                        </div>
                        <div class="info-label-group mb-0">
                            <i class="fa-solid fa-shield-check text-success"></i>
                            <span class="text-success">Terdaftar & Aktif</span>
                        </div>
                    </div>

                    <div class="col-md-3 text-md-end mt-4 mt-md-0">
                        <a href="detail.php?id=<?= $d['id_siswa']; ?>" class="btn-detail">
                            <i class="fa-solid fa-chart-line"></i> Lihat Laporan
                        </a>
                    </div>
                </div>
            </div>
    <?php
            }
        } else {
    ?>
            <div class="glass-card empty-state">
                <i class="fa-solid fa-user-xmark"></i>
                <h3>NISN Tidak Ditemukan</h3>
                <p>Pastikan nomor 10 digit NISN yang Anda masukkan sudah benar dan terdaftar di sistem sekolah.</p>
            </div>
    <?php
        }
    } else {
    ?>
        <div class="glass-card empty-state" style="background: rgba(255, 255, 255, 0.85); border: none;">
            <i class="fa-solid fa-fingerprint"></i>
            <h3>Kunci Akses Riwayat Siswa</h3>
            <p>Silakan masukkan nomor NISN anak Anda untuk memverifikasi data dan melacak kehadiran.</p>
        </div>
    <?php
    }
    ?>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</body>
</html>