<?php
include '../auth_guru.php'; 
include '../../config/koneksi.php';

// Ambil username dari session yang terproteksi
$username = $_SESSION['guru_username'];

$getGuru = mysqli_query($conn, 
"SELECT guru.id_guru, guru.nama_guru 
FROM guru 
JOIN pengguna ON guru.id_pengguna = pengguna.id_pengguna 
WHERE pengguna.username='$username'"
);

$guru_aktif = mysqli_fetch_array($getGuru);
$nama_guru_aktif = $guru_aktif ? $guru_aktif['nama_guru'] : $username;

$id_jadwal = $_GET['id_jadwal'];

$jadwal = mysqli_query($conn, 
"SELECT jadwal_mengajar.*, kelas.nama_kelas, mata_pelajaran.nama_mapel 
FROM jadwal_mengajar 
JOIN kelas ON jadwal_mengajar.id_kelas = kelas.id_kelas 
JOIN mata_pelajaran ON jadwal_mengajar.id_mapel = mata_pelajaran.id_mapel 
WHERE id_jadwal='$id_jadwal'"
);

$j = mysqli_fetch_array($jadwal);
if(!$j) { die("Jadwal tidak ditemukan."); }
$id_kelas = $j['id_kelas'];
$nama_mapel_saat_ini = $j['nama_mapel'];
$tanggal_hari_ini = date('Y-m-d');

// Deteksi apakah ini jadwal "Paket"
$is_paket = (stripos($nama_mapel_saat_ini, 'Paket') !== false);

$siswa = mysqli_query($conn, "SELECT * FROM siswa WHERE id_kelas='$id_kelas' ORDER BY nama_siswa ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Presensi | Dashboard Guru</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important; background-attachment: fixed !important; font-family: 'Inter', sans-serif; overflow-x: hidden; position: relative; margin: 0; min-height: 100vh; }
        
        /* Dekorasi Background */
        body::before { content: ""; position: fixed; width: 500px; height: 500px; background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 70%); border-radius: 50%; top: -150px; right: -100px; z-index: -1; animation: floating 8s infinite alternate ease-in-out; }
        body::after { content: ""; position: fixed; width: 400px; height: 400px; background: radial-gradient(circle, rgba(37, 99, 235, 0.05) 0%, transparent 70%); border-radius: 50%; bottom: -100px; left: 100px; z-index: -1; animation: floating 10s infinite alternate-reverse ease-in-out; }
        @keyframes floating { 0% { transform: translate(0, 0); } 100% { transform: translate(30px, 40px); } }

        /* Sidebar & Topbar */
        .sidebar { width: 240px; height: 100vh; background: #0c1e36; position: fixed; box-shadow: 4px 0 15px rgba(0,0,0,0.05); z-index: 1000; }
        .sidebar-brand { padding: 20px; display: flex; align-items: center; justify-content: center; height: 100px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); }
        .logo-sidebar { width: 70px !important; height: auto !important; }
        .sidebar .menu-group { padding-top: 15px; }
        .sidebar a { display: flex; align-items: center; gap: 15px; color: #6e84a1; padding: 14px 25px; text-decoration: none; font-weight: 500; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover, .sidebar a.active { color: white; }
        .sidebar a.active { font-weight: 700; background: transparent; }
         .btn-logout-sidebar {
            display: flex; align-items: center; gap: 10px; background: #ef4444 !important; color: white !important; margin: 30px 20px; border-radius: 6px; justify-content: center;
            font-weight: 700 !important; font-size: 14px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); text-decoration: none;
        }
        .btn-logout-sidebar:hover { background: #dc2626 !important; }
        
        .topbar { margin-left: 240px; background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; height: 65px; display: flex; align-items: center; justify-content: flex-end; padding: 0 40px; box-shadow: 0 4px 12px rgba(12, 30, 54, 0.15); border-left: 1px solid rgba(255, 255, 255, 0.05); position: relative; z-index: 10; }
        .topbar .user-info { color: white; font-size: 13px; font-weight: 500; }
        
        /* Content & Cards */
        .content { margin-left: 240px; padding: 35px; position: relative; z-index: 2; }
        .header-banner { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); padding: 25px 30px; border-radius: 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border: 1px solid rgba(255, 255, 255, 0.6); box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .icon-circle-blue { width: 60px; height: 60px; background: #00b0ff; color: white; display: flex; align-items: center; justify-content: center; border-radius: 16px; font-size: 24px; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3); }
        .badge-info-label { background: #e0e7ff; color: #4f46e5; padding: 8px 16px; border-radius: 10px; font-weight: 600; margin-left: 10px; font-size: 13px; display: inline-block; }

        .card-custom { background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(255, 255, 255, 0.6); }
        
        /* ====================================================================== */
        /* UPDATE: Panel Global Mapel Dropdown Diperkecil & Proporsional          */
        /* ====================================================================== */
        .panel-fokus-mapel { 
            background: #eff6ff; 
            border: 1px solid #93c5fd; 
            border-radius: 16px; 
            padding: 15px 20px; /* Padding ditipisin */
            margin-bottom: 15px; /* Margin dikecilin */
            display: flex; 
            align-items: center; 
            gap: 15px; 
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.08); 
            transition: 0.3s; 
            max-width: 550px; /* Lebar dibatasin biar ga panjang sebelah */
        }
        .panel-fokus-mapel:hover { border-color: #3b82f6; box-shadow: 0 8px 25px rgba(59, 130, 246, 0.15); }
        
        /* Table Styling Fix */
        .table-responsive { border-radius: 12px; border: 1px solid #e2e8f0; background: #ffffff; }
        .table thead th { border-bottom: 2px solid #e2e8f0; border-top: none; color: #0f172a; font-weight: 700; font-size: 13px; text-transform: uppercase; padding: 15px 12px; }
        .table tbody td { padding: 16px 12px; font-size: 14px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        .table tbody tr:hover td { background-color: #f8fafc; }

        /* Radio Buttons Presensi Fix */
        .radio-group { display: flex; flex-wrap: wrap; gap: 15px; }
        .form-check { display: flex; align-items: center; gap: 6px; margin: 0; padding: 0; }
        .form-check-input { cursor: pointer; width: 18px; height: 18px; margin: 0 !important; border-color: #cbd5e1; }
        .form-check-input:checked { background-color: #00b0ff; border-color: #00b0ff; }
        .form-check-label { cursor: pointer; font-size: 14px; font-weight: 600; color: #475569; margin: 0; user-select: none; }

        /* Dropdown & Input Form Custom */
        .form-select-custom { border-radius: 8px; border: 1px solid #cbd5e1; font-size: 13px; padding: 8px 12px; color: #1e293b; width: 100%; box-shadow: none; transition: 0.2s; cursor: pointer; }
        .form-select-custom:focus { border-color: #00b0ff; box-shadow: 0 0 0 3px rgba(0, 176, 255, 0.15); }
        
        .note-container { display: none; margin-top: 12px; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
        .form-control-custom { border-radius: 8px; font-size: 13px; padding: 10px 15px; width: 100%; border: 1px solid #cbd5e1; transition: 0.2s; }
        .form-control-custom:focus { border-color: #00b0ff; box-shadow: 0 0 0 3px rgba(0, 176, 255, 0.15); outline: none; }
        
        /* Buttons */
        .btn-note { background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; transition: 0.2s; width: 100%; }
        .btn-note:hover { background: #e2e8f0; color: #475569; }
        .btn-note.active { background: #e0f2fe; color: #0077e6; border-color: #00b0ff; }
        
        .btn-save { background: #00b0ff; border: none; padding: 12px 30px; border-radius: 10px; font-weight: 600; font-size: 14px; color: white; transition: 0.3s; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.2); }
        .btn-save:hover { background: #0091ea; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0, 176, 255, 0.3); color: white; }
        .btn-back { background: #f1f5f9; color: #475569; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 600; font-size: 14px; transition: 0.2s; text-decoration: none; }
        .btn-back:hover { background: #e2e8f0; color: #1e293b; }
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
        <div class="d-flex align-items-center gap-4">
            <div class="icon-circle-blue"><i class="fa-solid fa-clipboard-user"></i></div>
            <div>
                <h2 class="m-0 fw-bold" style="color: #0f172a; font-size: 24px;">Input Presensi Siswa</h2>
                <p class="text-muted m-0 small mt-1">Pastikan status kehadiran & evaluasi diisi dengan teliti</p>
            </div>
        </div>
        <div class="text-end">
            <div class="badge-info-label mb-2"><i class="fa-solid fa-school me-2"></i>Kelas <?= htmlspecialchars($j['nama_kelas']); ?></div><br>
            <div class="badge-info-label m-0"><i class="fa-solid fa-book me-2"></i><?= htmlspecialchars($j['nama_mapel']); ?></div>
        </div>
    </div>

    <div class="card-custom">
        <form action="proses_input.php" method="POST">
            <input type="hidden" name="id_jadwal" value="<?= $id_jadwal; ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal_hari_ini; ?>">

            <?php if($is_paket) { ?>
            <div class="panel-fokus-mapel">
                <div class="d-none d-md-block">
                    <i class="fa-solid fa-person-chalkboard text-primary opacity-75" style="font-size: 35px;"></i>
                </div>
                <div class="flex-grow-1">
                    <label class="fw-bold text-primary mb-2" style="font-size: 14px;">
                        Fokus Mata Pelajaran Sesi Ini <span class="text-danger">*</span>
                    </label>
                    <select name="mapel_sesi_global" class="form-select shadow-sm" required style="border-radius: 10px; font-size: 13.5px; border-color: #93c5fd; cursor: pointer;">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                        <option value="Matematika">Matematika</option>
                        <option value="IPAS">IPAS</option>
                        <option value="Pendidikan Pancasila">Pendidikan Pancasila</option>
                        <option value="Seni Rupa">Seni Rupa</option>
                    </select>
                </div>
            </div>
            <div class="text-muted small mb-4 fw-medium">
                <i class="fa-solid fa-circle-info me-1"></i> Pilihan mapel di atas otomatis diterapkan ke seluruh siswa.
            </div>
            <?php } ?>

            <div class="table-responsive shadow-sm">
                <table class="table align-middle m-0">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="25%">Nama Lengkap Siswa</th>
                            <th width="35%">Status Kehadiran</th>
                            <th width="17%">Evaluasi Sikap</th>
                            <th width="18%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        while($s = mysqli_fetch_array($siswa)){ 
                            $id_siswa = $s['id_siswa'];
                            $cek_data = mysqli_query($conn, "SELECT status_hadir FROM presensi WHERE id_siswa='$id_siswa' AND tanggal='$tanggal_hari_ini' AND id_mapel='$j[id_mapel]' LIMIT 1");
                            $res = mysqli_fetch_array($cek_data);
                            $status_terpilih = $res ? $res['status_hadir'] : 'Hadir';
                        ?>
                        <tr>
                            <td class="fw-bold text-muted text-center"><?= $no++ ?></td>
                            <td>
                                <b style="color: #0f172a; font-weight: 700; font-size: 14.5px;"><?= htmlspecialchars($s['nama_siswa']); ?></b>
                                <input type="hidden" name="id_siswa[]" value="<?= $id_siswa; ?>">
                                
                                <div class="note-container" id="container_catatan_<?= $id_siswa; ?>">
                                    <input type="text" name="keterangan[<?= $id_siswa; ?>]" class="form-control form-control-custom shadow-sm" placeholder="Ketik catatan di sini...">
                                </div>
                            </td>
                            <td>
                                <div class="radio-group">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_hadir[<?= $id_siswa; ?>]" id="hadir_<?= $id_siswa; ?>" value="Hadir" <?= ($status_terpilih == 'Hadir')?'checked':''; ?>>
                                        <label class="form-check-label" for="hadir_<?= $id_siswa; ?>">Hadir</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_hadir[<?= $id_siswa; ?>]" id="izin_<?= $id_siswa; ?>" value="Izin" <?= ($status_terpilih == 'Izin')?'checked':''; ?>>
                                        <label class="form-check-label" for="izin_<?= $id_siswa; ?>">Izin</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_hadir[<?= $id_siswa; ?>]" id="sakit_<?= $id_siswa; ?>" value="Sakit" <?= ($status_terpilih == 'Sakit')?'checked':''; ?>>
                                        <label class="form-check-label" for="sakit_<?= $id_siswa; ?>">Sakit</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status_hadir[<?= $id_siswa; ?>]" id="alpa_<?= $id_siswa; ?>" value="Alpa" <?= ($status_terpilih == 'Alpa')?'checked':''; ?>>
                                        <label class="form-check-label" for="alpa_<?= $id_siswa; ?>">Alpa</label>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <select name="sikap[<?= $id_siswa; ?>]" class="form-select form-select-custom shadow-sm">
                                    <option value="Sangat Baik">Sangat Baik</option>
                                    <option value="Baik" selected>Baik</option>
                                    <option value="Cukup">Cukup</option>
                                    <option value="Kurang">Kurang</option>
                                </select>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-note" onclick="toggleCatatan('<?= $id_siswa; ?>', this)">
                                    <i class="fa-regular fa-note-sticky me-1"></i> Catatan Khusus
                                </button>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="index.php" class="btn btn-back"><i class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                <button type="submit" class="btn btn-save"><i class="fa-solid fa-cloud-arrow-up me-2"></i> Simpan Presensi Sesi Ini</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleCatatan(idSiswa, btn) {
        const container = document.getElementById('container_catatan_' + idSiswa);
        if (container.style.display === 'block') {
            container.style.display = 'none'; 
            btn.classList.remove('active');
        } else {
            container.style.display = 'block'; 
            btn.classList.add('active');
            container.querySelector('input').focus();
        }
    }
</script>

<!-- CDN SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Tangkap event saat tombol simpan diklik menggunakan class .btn-save
    document.addEventListener("DOMContentLoaded", function() {
        const btnSimpan = document.querySelector('.btn-save'); 

        if (btnSimpan) {
            btnSimpan.addEventListener('click', function(e) {
                e.preventDefault(); // Cegah form langsung submit sebelum diklik OK
                let form = this.closest('form');

                Swal.fire({
                    title: 'Berhasil Disimpan!',
                    text: 'Data presensi sesi ini telah berhasil disimpan.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3b82f6',
                    background: '#1e293b',
                    color: '#fff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit(); // Lanjutkan proses simpan ke database setelah user klik OK
                    }
                });
            });
        }
    });
</script>
</body>
</html>