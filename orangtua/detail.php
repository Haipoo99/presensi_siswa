<?php
session_start();
include '../config/koneksi.php';

$id = $_GET['id'];

// 1. DATA PROFILE SISWA
$siswa = mysqli_query($conn,
    "SELECT siswa.*, kelas.nama_kelas
     FROM siswa
     JOIN kelas ON siswa.id_kelas = kelas.id_kelas
     WHERE siswa.id_siswa='$id'"
);
$dataSiswa = mysqli_fetch_array($siswa);

// 2. QUERY GABUNGAN: Mengikat presensi dengan evaluasi berdasarkan id_jadwal agar tidak double
$riwayat_gabungan = mysqli_query($conn,
    "SELECT 
        p.tanggal, 
        p.status_hadir, 
        IFNULL(e.sikap, '-') AS sikap,
        IFNULL(e.keterangan, '-') AS keterangan,
        IFNULL(m.nama_mapel, 'Umum') AS nama_mapel
     FROM presensi p
     LEFT JOIN evaluasi_aktivitas e ON p.id_siswa = e.id_siswa 
          AND p.tanggal = e.tanggal 
          AND p.id_jadwal = e.id_jadwal
     LEFT JOIN mata_pelajaran m ON p.id_mapel = m.id_mapel
     WHERE p.id_siswa='$id'
     GROUP BY p.tanggal, p.id_jadwal, p.id_mapel
     ORDER BY p.tanggal DESC, p.id_jadwal ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Detail Rekapitulasi | Portal Siswa</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            padding: 40px 20px;
        }

        body::before { 
            content: ""; position: fixed; width: 600px; height: 600px; 
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%); 
            border-radius: 50%; top: -150px; left: -100px; z-index: -1; 
            animation: floating 8s infinite alternate ease-in-out; 
        }

        @keyframes floating {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 40px); }
        }
        
        .container-box { max-width: 1050px; margin: auto; position: relative; z-index: 10; }
        
        .glass-card { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); border-radius: 24px; padding: 35px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); border: 1px solid rgba(255, 255, 255, 0.8); margin-bottom: 30px; }
        .profile-header { display: flex; flex-direction: column; align-items: center; text-align: center; margin-bottom: 30px; }
        .avatar-circle { width: 90px; height: 90px; border-radius: 25px; background: linear-gradient(135deg, #00b0ff, #0077e6); display: flex; justify-content: center; align-items: center; font-size: 35px; color: white; margin-bottom: 20px; box-shadow: 0 10px 25px rgba(0, 176, 255, 0.3); }
        .profile-header h2 { font-weight: 800; color: #0f172a; font-size: 28px; margin-bottom: 5px; }
        
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; }
        .info-item { background: #ffffff; padding: 20px; border-radius: 16px; border: 1px solid #e2e8f0; }
        .info-label { font-size: 13px; color: #94a3b8; text-transform: uppercase; font-weight: 600; margin-bottom: 5px; }
        .info-value { font-weight: 700; font-size: 16px; color: #1e293b; }

        .section-title { font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
        
        .table-responsive { border-radius: 12px; overflow: hidden; border: 1px solid #cbd5e1; background: #ffffff; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table { margin: 0 !important; }
        .table thead th { background: #0f172a; color: #ffffff; font-weight: 600; font-size: 13px; text-transform: uppercase; padding: 15px 20px; border: 1px solid #1e293b !important; text-align: center; }
        .table tbody td { padding: 14px 20px; font-size: 14px; color: #1e293b; border: 1px solid #cbd5e1; vertical-align: middle; }
        .table tbody tr:nth-child(even) td { background-color: #f8fafc; }
        .table tbody tr:hover td { background-color: #e2e8f0 !important; }
        
        .badge-soft { padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 12px; display: inline-block; }
        .badge-hadir { background: #16a34a; color: white; }
        .badge-izin { background: #ca8a04; color: white; }
        .badge-sakit { background: #0284c7; color: white; }
        .badge-alpa { background: #dc2626; color: white; }

        .btn-back { background: #00b0ff; color: white; border: none; font-weight: 700; padding: 14px 28px; border-radius: 14px; font-size: 15px; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; transition: 0.3s; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3); }
        .btn-back:hover { background: #0091ea; color: white; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 176, 255, 0.4); }
        .empty-row { text-align: center; padding: 40px !important; color: #94a3b8 !important; font-size: 14px !important; }
    </style>
</head>
<body>

<div class="container-box">
    <?php if($dataSiswa){ ?>
    <div class="glass-card">
        <div class="profile-header">
            <div class="avatar-circle"><i class="fa-regular fa-user"></i></div>
            <h2><?= htmlspecialchars($dataSiswa['nama_siswa']); ?></h2>
            <p class="text-muted fw-medium">Rekapitulasi Kehadiran & Aktivitas Belajar</p>
        </div>
        <div class="info-grid">
            <div class="info-item"><div class="info-label">NISN</div><div class="info-value text-primary"><?= htmlspecialchars($dataSiswa['nisn']); ?></div></div>
            <div class="info-item"><div class="info-label">Jenis Kelamin</div><div class="info-value"><?= htmlspecialchars($dataSiswa['jenis_kelamin']); ?></div></div>
            <div class="info-item"><div class="info-label">Status Siswa</div><div class="info-value text-success"><i class="fa-solid fa-check-circle me-1"></i> Aktif</div></div>
            <div class="info-item"><div class="info-label">Kelas Terdaftar</div><div class="info-value">Kelas <?= htmlspecialchars($dataSiswa['nama_kelas']); ?></div></div>
        </div>
    </div>

    <div class="glass-card">
        <div class="section-title"><i class="fa-solid fa-layer-group text-primary"></i> Laporan Terpadu (Presensi & Evaluasi)</div>
        <div class="table-responsive">
            <table class="table align-middle table-bordered">
                <thead>
                    <tr>
                        <th width="15%">Tanggal Masuk</th>
                        <th width="20%">Mata Pelajaran</th>
                        <th width="15%">Kehadiran</th>
                        <th width="15%">Sikap</th>
                        <th width="35%">Keterangan Khusus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if(mysqli_num_rows($riwayat_gabungan) > 0) {
                        while($r = mysqli_fetch_array($riwayat_gabungan)){
                            $status = $r['status_hadir'];
                            $class = '';
                            if($status == 'Hadir') { $class = 'badge-hadir'; }
                            elseif($status == 'Izin') { $class = 'badge-izin'; }
                            elseif($status == 'Sakit') { $class = 'badge-sakit'; }
                            else { $class = 'badge-alpa'; }

                            // SIHIR UI: Merapikan tampilan mapel & keterangan
                            $tampil_mapel = $r['nama_mapel'];
                            $tampil_keterangan = $r['keterangan'];

                            // Skenario 1: Jika guru mengisi dropdown & teks (Contoh: "[IPAS] Rajin")
                            if (!empty($tampil_keterangan) && preg_match('/^\[(.*?)\]\s*(.*)$/', $tampil_keterangan, $matches)) {
                                $tampil_mapel = $matches[1]; // Pindahkan isi kurung siku ke kolom mapel
                                $tampil_keterangan = $matches[2]; // Sisakan teksnya saja
                            } 
                            // Skenario 2: Jika guru cuma pilih dropdown mapel aja tanpa teks
                            elseif (!empty($tampil_keterangan) && preg_match('/^Fokus pada mapel (.*)$/i', $tampil_keterangan, $matches)) {
                                $tampil_mapel = $matches[1];
                                $tampil_keterangan = '-'; 
                            } 
                            // Skenario 3: Jika mapel paketan tapi guru nggak milih dropdown mapel
                            elseif (stripos($tampil_mapel, 'Paket') !== false) {
                                $tampil_mapel = "Pembelajaran Tematik";
                            }
                    ?>
                    <tr>
                        <td class="fw-bold text-dark text-center"><?= date('d M Y', strtotime($r['tanggal'])); ?></td>
                        <td class="fw-bold" style="color: #475569;"><?= htmlspecialchars($tampil_mapel); ?></td>
                        <td class="text-center"><span class="badge-soft <?= $class; ?>"><?= htmlspecialchars($status); ?></span></td>
                        <td class="fw-bold text-success text-center"><?= htmlspecialchars($r['sikap']); ?></td>
                        <td style="font-size: 13.5px; color: #334155;">
                            <?= ($tampil_keterangan && $tampil_keterangan != '-') ? '<i>"'.htmlspecialchars($tampil_keterangan).'"</i>' : '<span class="text-muted opacity-50">-</span>'; ?>
                        </td>
                    </tr>
                    <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5' class='empty-row'><i class='fa-solid fa-folder-open fa-2x mb-3 d-block opacity-50'></i>Belum ada data pembelajaran yang tercatat</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php } else { ?>
    <div class="glass-card text-center py-5">
        <i class="fa-solid fa-user-xmark fa-4x text-muted mb-3"></i>
        <h3>Data Tidak Ditemukan</h3>
        <p class="text-muted">Pastikan URL atau ID siswa valid.</p>
    </div>
    <?php } ?>

    <div class="text-start mb-5">
        <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali Ke Pencarian</a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</body>
</html>