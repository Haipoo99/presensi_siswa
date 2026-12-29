<?php
// 1. Gunakan file auth_admin.php untuk proteksi & session yang aman
include '../auth_admin.php'; 
include '../../config/koneksi.php';

// --- LOGIKA PROSES HAPUS ---
if(isset($_GET['aksi']) && $_GET['aksi'] == 'hapus'){
    $id_hapus = $_GET['id'];
    $query_hapus = mysqli_query($conn, "DELETE FROM jadwal_mengajar WHERE id_jadwal='$id_hapus'");
    
    if($query_hapus){
        $_SESSION['sukses'] = "Ploting jadwal mengajar guru telah berhasil dihapus dari sistem.";
    } else {
        $_SESSION['gagal'] = "Gagal menghapus jadwal mengajar dari database.";
    }
    header("Location: index.php");
    exit();
}

// Query JOIN dengan pengurutan Hari secara kronologis & Jam Mulai
$data = mysqli_query($conn, 
"SELECT jadwal_mengajar.*, 
guru.nama_guru, 
kelas.nama_kelas, 
mata_pelajaran.nama_mapel 
FROM jadwal_mengajar 
JOIN guru ON jadwal_mengajar.id_guru = guru.id_guru 
JOIN kelas ON jadwal_mengajar.id_kelas = kelas.id_kelas 
JOIN mata_pelajaran ON jadwal_mengajar.id_mapel = mata_pelajaran.id_mapel 
ORDER BY FIELD(jadwal_mengajar.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), jadwal_mengajar.jam_mulai ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Jadwal Mengajar | Dashboard Petugas TU</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important;
            background-attachment: fixed !important;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            position: relative;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        body::before {
            content: ""; position: fixed; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 70%);
            border-radius: 50%; top: -150px; right: -100px; z-index: -1;
            animation: floating 8s infinite alternate ease-in-out;
        }

        body::after {
            content: ""; position: fixed; width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.05) 0%, transparent 70%);
            border-radius: 50%; bottom: -100px; left: 100px; z-index: -1;
            animation: floating 10s infinite alternate-reverse ease-in-out;
        }

        @keyframes floating {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 40px); }
        }

        .sidebar {
            width: 240px; height: 100vh; background: #0c1e36; position: fixed; padding-top: 0px; box-shadow: 4px 0 15px rgba(0,0,0,0.05); z-index: 1000;
        }
        
        .sidebar-brand {
            padding: 20px; display: flex; align-items: center; justify-content: center; height: 100px; border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }
        
        .logo-sidebar {
            width: 70px !important; height: auto !important; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .sidebar .menu-group { padding-top: 15px; }
        .sidebar a { 
            display: flex; align-items: center; gap: 15px; color: #6e84a1; padding: 14px 25px; text-decoration: none; font-weight: 500; font-size: 14px; transition: 0.2s; 
        }
        .sidebar a:hover { color: #fff; background: rgba(255,255,255,0.02); }
        .sidebar a.active { background: transparent; color: white; font-weight: 700; }

        .btn-logout-sidebar {
            display: flex; align-items: center; gap: 10px; background: #ef4444 !important; color: white !important; margin: 30px 20px; border-radius: 6px; justify-content: center;
            font-weight: 700 !important; font-size: 14px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); text-decoration: none;
        }
        .btn-logout-sidebar:hover { background: #dc2626 !important; }

        .topbar {
            margin-left: 240px; background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; height: 65px; display: flex; align-items: center; justify-content: flex-end; padding: 0 40px; box-shadow: 0 4px 12px rgba(12, 30, 54, 0.15); border-left: 1px solid rgba(255, 255, 255, 0.05); position: relative; z-index: 10;
        }
        .topbar .user-info { color: #ffffff !important; font-size: 13px; font-weight: 500; letter-spacing: 0.3px; }
        .topbar .user-info i { color: #00b0ff !important; }

        .content { margin-left: 240px; padding: 35px; position: relative; z-index: 2; background: transparent !important; }
        
        .card-custom {
            background: rgba(255, 255, 255, 0.7) !important; padding: 30px; border-radius: 30px; border: 1px solid rgba(255, 255, 255, 0.5); box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05); backdrop-filter: blur(20px); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card-custom h2 { font-weight: 600; color: #000000; font-size: 26px; margin-bottom: 35px; letter-spacing: -0.5px; }

        .btn-tambah {
            background: #00b0ff; color: white; border: none; font-weight: 600; padding: 9px 20px; border-radius: 6px; font-size: 13px; transition: 0.2s; text-decoration: none; display: inline-flex; align-items: center;
        }
        .btn-tambah:hover { background: #0091ea; color: white; }

        .dataTables_filter { float: right; position: relative; }
        .dataTables_filter input { border: 1px solid #e2e8f0; padding: 8px 16px 8px 38px; border-radius: 20px; width: 240px; font-size: 13px; background-color: #fff; color: #334155; outline: none; }
        .dataTables_filter::before { content: "\f002"; font-family: "Font Awesome 6 Free"; font-weight: 900; position: absolute; left: 16px; top: 10px; color: #94a3b8; font-size: 12px; z-index: 10; }

        .table { margin-top: 30px !important; margin-bottom: 20px !important; border-color: #edf2f7; }
        .table thead th { color: #000000; font-weight: 600; font-size: 13px; border-top: none; border-bottom: 2px solid #edf2f7; padding: 12px 10px; background: #fff; text-transform: none; letter-spacing: normal; background-image: none !important; padding-right: 10px !important; cursor: default !important; }
        .table thead th::before, .table thead th::after { display: none !important; content: "" !important; }
        .table tbody tr td { padding: 16px 10px; font-size: 13px; color: #334155; font-weight: 400; border-bottom: 1px solid #f1f5f9; background: #fff; }
        .table tbody tr:hover td { background-color: #f8fafc !important; }

        .icon-jadwal-box { width: 40px; height: 40px; border-radius: 12px; background: #f3e8ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .badge-day { background-color: #fff7ed; color: #c2410c; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 11px; border: 1px solid #ffedd5; display: inline-block; }
        .badge-time { background-color: #f0f9ff; color: #0369a1; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 11px; border: 1px solid #e0f2fe; display: inline-block; }

        .btn-edit-action { width: 30px; height: 30px; background: #ff9f43; color: white; border: none; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; text-decoration: none; transition: 0.2s; }
        .btn-edit-action:hover { background: #ee5a24; color: white; }
        
        .btn-hapus-action { width: 30px; height: 30px; background: #ee5a24; color: white; border: none; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; text-decoration: none; transition: 0.2s; cursor: pointer; }
        .btn-hapus-action:hover { background: #d63031; color: white; }

        .dataTables_length, .dataTables_info { display: none !important; }
        .dataTables_paginate { margin-top: 15px; }
        .page-link { font-size: 12px; padding: 6px 12px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../../assets/logo-sekolah.png" alt="Logo Sekolah" class="logo-sidebar">
    </div>
    <div class="menu-group">
        <a href="../dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="../guru/index.php" ><i class="fa-solid fa-chalkboard-user"></i> Kelola Guru</a>
        <a href="../kelas/index.php"><i class="fa-solid fa-school"></i> Kelola Kelas</a>
        <a href="../siswa/index.php"><i class="fa-solid fa-users"></i> Kelola Siswa</a>
        <a href="../mata_pelajaran/index.php"><i class="fa-solid fa-book"></i> Mata Pelajaran</a>
        <a href="../jadwal_mengajar/index.php" class="active"><i class="fa-solid fa-calendar-days"></i> Jadwal Mengajar</a>
    </div>
    <a href="../../auth/logout.php" class="btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout</a>
</div>

<div class="topbar">
    <div class="user-info">
        <i class="fa-regular fa-user me-2"></i>Petugas TU (<?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?>)
    </div>
</div>

<div class="content">
    <div class="card-custom">
        <h2>Master Data Jadwal Mengajar</h2>

        <div class="row align-items-center mb-2">
            <div class="col-md-6">
                <a href="tambah.php" class="btn btn-tambah">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Jadwal
                </a>
            </div>
            <div class="col-md-6 text-end" id="kontainer-pencarian">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="tabel-jadwal-datatables">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Guru Pengajar</th>
                        <th width="25%">Kelas / Mapel</th>
                        <th width="25%">Waktu</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(mysqli_num_rows($data) > 0) {
                        $no = 1; 
                        while($d = mysqli_fetch_array($data)){ 
                    ?>
                    <tr>
                        <td class="text-secondary"><?= $no++ ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-jadwal-box shadow-sm">
                                    <i class="fa-solid fa-user-tie"></i>
                                </div>
                                <span style="font-weight: 500; color: #334155; font-size: 14.5px;"><?= htmlspecialchars($d['nama_guru']); ?></span>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #0f172a; margin-bottom: 2px;">Kelas <?= htmlspecialchars($d['nama_kelas']); ?></div>
                            <span class="text-secondary" style="font-size: 12px;"><?= htmlspecialchars($d['nama_mapel']); ?></span>
                        </td>
                        <td>
                            <div class="mb-1"><span class="badge-day"><?= htmlspecialchars($d['hari']); ?></span></div>
                            <span class="badge-time"><i class="fa-regular fa-clock me-1"></i><?= htmlspecialchars($d['jam_mulai']); ?> - <?= htmlspecialchars($d['jam_selesai']); ?></span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?id=<?= $d['id_jadwal']; ?>" class="btn-edit-action" title="Edit Jadwal">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a href="hapus.php" data-href="hapus.php?aksi=hapus&id=<?= $d['id_jadwal']; ?>" class="btn-hapus-action" title="Hapus Jadwal">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php } 
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {
    var table = $('#tabel-jadwal-datatables').DataTable({
        "dom": '<"top"f>rt<"bottom"p><"clear">',
        "ordering": false,
        "language": {
            "search": "",
            "searchPlaceholder": "Cari data jadwal...",
            "emptyTable": "Belum ada jadwal mengajar terdaftar."
        },
        "pageLength": 10
    });
    
    $('.dataTables_filter').appendTo('#kontainer-pencarian');
    $('.dataTables_filter label').contents().filter(function() {
        return this.nodeType === 3;
    }).remove();
});

<?php if(isset($_SESSION['sukses'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?= $_SESSION['sukses']; ?>',
        confirmButtonColor: '#00b0ff',
        confirmButtonText: 'Oke',
        timer: 2500,
        background: 'rgba(255, 255, 255, 0.95)',
        backdrop: `rgba(15, 23, 42, 0.4)`
    });
<?php unset($_SESSION['sukses']); endif; ?>

<?php if(isset($_SESSION['gagal'])): ?>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?= $_SESSION['gagal']; ?>',
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Coba Lagi'
    });
<?php unset($_SESSION['gagal']); endif; ?>

document.querySelectorAll('.btn-hapus-action').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const targetUrl = this.getAttribute('data-href');

        Swal.fire({
            html: `
                <div style="text-align: center; padding: 10px 0;">
                    <div style="font-size: 60px; color: #dc3545; margin-bottom: 20px;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                    </div>
                    <h4 style="font-family: 'Inter', sans-serif; font-weight: 600; color: #1e293b; margin-bottom: 10px;">
                        Apakah yakin ingin menghapus data ?
                    </h4>
                    <p class="text-muted small">Jadwal yang dihapus akan hilang dari sistem dan aplikasi guru.</p>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#00b0ff',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Cancel',
            background: 'rgba(255, 255, 255, 0.95)',
            backdrop: `rgba(15, 23, 42, 0.4)`
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = targetUrl;
            }
        });
    });
});
</script>

</body>
</html>