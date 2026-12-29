<?php
// 1. Gunakan file auth_admin.php untuk proteksi & session yang aman
include '../auth_admin.php'; 
include '../../config/koneksi.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);
$data = mysqli_query($conn, "SELECT * FROM kelas WHERE id_kelas='$id'");
$d = mysqli_fetch_array($data);

if (!$d) {
    echo "<script>alert('Data kelas tidak ditemukan!'); window.location='index.php';</script>";
    exit();
}

$swal_error = "";

if(isset($_POST['submit'])){
    $nama_kelas = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
    
    // Cek duplikat nama kelas pada ID lain agar tidak bentrok
    $cek_duplikat = mysqli_query($conn, "SELECT * FROM kelas WHERE nama_kelas='$nama_kelas' AND id_kelas != '$id'");
    
    if (mysqli_num_rows($cek_duplikat) > 0) {
        $swal_error = "Nama ruangan kelas tersebut sudah ada/terdaftar!";
    } else {
        // Jalankan query update data kelas
        $query = mysqli_query($conn, "UPDATE kelas SET nama_kelas='$nama_kelas' WHERE id_kelas='$id'");
        
        if($query){
            // Cukup gunakan session sukses agar notifnya ditangkap 1 kali bersih di index.php
            $_SESSION['sukses'] = "Data ruangan kelas telah berhasil diperbarui.";
            header("Location: index.php");
            exit();
        } else {
            $swal_error = "Gagal memperbarui data kelas.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Kelas | Dashboard Petugas TU</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important;
            background-attachment: fixed !important;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            position: relative;
            margin: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Dekorasi Lingkaran Cahaya Floating */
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

        /* ==========================================================================
           SIDEBAR - Gelap Pekat Solid Sesuai Template Master
           ========================================================================== */
        .sidebar {
            width: 240px; height: 100vh; background: #0c1e36; position: fixed; padding-top: 0px; box-shadow: 4px 0 15px rgba(0,0,0,0.05); z-index: 1000;
        }
        
        /* Header Sidebar: Dibuat Center & Proporsional */
        .sidebar-brand {
            padding: 20px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }
        
        /* Ukuran Logo Disesuaikan Agar Pas & Estetik */
        .logo-sidebar {
            width: 70px !important; 
            height: auto !important;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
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

        /* ==========================================================================
           TOPBAR - Efek Gradasi (Muda ke Gelap) Template Master
           ========================================================================== */
        .topbar {
            margin-left: 240px; 
            background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; 
            height: 65px; 
            display: flex; 
            align-items: center; 
            justify-content: flex-end; 
            padding: 0 40px; 
            box-shadow: 0 4px 12px rgba(12, 30, 54, 0.15);
            border-left: 1px solid rgba(255, 255, 255, 0.05);
            position: relative;
            z-index: 10;
        }
        .topbar .user-info { 
            color: #ffffff !important; 
            font-size: 13px; 
            font-weight: 500; 
            letter-spacing: 0.3px; 
        }
        .topbar .user-info i { color: #00b0ff !important; } 

        /* CONTENT */
        .content { 
            margin-left: 240px; 
            padding: 40px; 
            background: transparent !important;
            position: relative;
            z-index: 2; 
        }

        /* FORM CARD GLASSMORPHISM - Identik dengan Screenshot */
        .card-custom {
            background: rgba(255, 255, 255, 0.8) !important; 
            backdrop-filter: blur(20px);
            border-radius: 20px; 
            padding: 40px; 
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6); 
            max-width: 600px; 
            margin: auto;
        }

        .header-edit { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
        
        /* Ikon Hijau Tosca Khusus Menu Kelas */
        .icon-circle { 
            width: 55px; height: 55px; background: #ecfdf5; color: #10b981; 
            display: flex; align-items: center; justify-content: center; 
            border-radius: 16px; font-size: 22px; 
        }
        
        .header-edit h3 { font-weight: 700; color: #0f172a; font-size: 22px; margin: 0; letter-spacing: -0.5px; }
        .header-edit p { color: #64748b; font-size: 13.5px; margin-top: 3px; }

        /* FORM INPUT STYLING */
        .form-label { font-weight: 600; color: #334155; margin-bottom: 8px; font-size: 13px; }
        .form-control { 
            border-radius: 10px; padding: 12px 16px; border: 1px solid #cbd5e1; 
            transition: 0.3s; background: #ffffff; font-size: 14px; color: #1e293b;
        }
        .form-control:focus { 
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.15); border-color: #10b981; background: #fff; outline: none;
        }

        /* BUTTONS */
        .btn-update { 
            background: #10b981; border: none; padding: 12px 25px; border-radius: 10px; 
            font-weight: 600; font-size: 14px; color: white; transition: 0.2s; display: flex; justify-content: center; align-items: center;
        }
        .btn-update:hover { background: #059669; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2); }
        
        .btn-back { 
            background: #f1f5f9; color: #475569; border: none; padding: 12px 25px; border-radius: 10px; 
            font-weight: 600; font-size: 14px; transition: 0.2s; text-decoration: none; display: inline-flex; justify-content: center; align-items: center; 
        }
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
        <a href="../guru/index.php"><i class="fa-solid fa-chalkboard-user"></i> Kelola Guru</a>
        <a href="../kelas/index.php" class="active"><i class="fa-solid fa-school"></i> Kelola Kelas</a>
        <a href="../siswa/index.php"><i class="fa-solid fa-users"></i> Kelola Siswa</a>
        <a href="../mata_pelajaran/index.php"><i class="fa-solid fa-book"></i> Mata Pelajaran</a>
        <a href="../jadwal_mengajar/index.php"><i class="fa-solid fa-calendar-days"></i> Jadwal Mengajar</a>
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
        <div class="header-edit">
            <div class="icon-circle shadow-sm">
                <i class="fa-solid fa-school-flag"></i>
            </div>
            <div>
                <h3>Edit Data Kelas</h3>
                <p>Ubah informasi nama ruangan kelas</p>
            </div>
        </div>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Nama Kelas</label>
                <input type="text" name="nama_kelas" class="form-control" value="<?= htmlspecialchars($d['nama_kelas']); ?>" required>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" name="submit" class="btn btn-update flex-grow-1">
                    <i class="fa-solid fa-rotate me-2"></i> Update Data Kelas
                </button>
                <a href="index.php" class="btn btn-back px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Trigger SweetAlert HANYA jika ada error validasi duplikat nama kelas
    <?php if (!empty($swal_error)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memperbarui!',
            text: '<?= $swal_error; ?>',
            confirmButtonColor: '#10b981'
        });
    <?php endif; ?>
</script>

</body>
</html>