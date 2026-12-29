<?php
// 1. Gunakan file auth_admin.php untuk proteksi & session yang aman
include '../auth_admin.php'; 
include '../../config/koneksi.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);
$data = mysqli_query($conn, "SELECT * FROM jadwal_mengajar WHERE id_jadwal='$id'");
$d = mysqli_fetch_array($data);

if (!$d) {
    echo "<script>alert('Data jadwal tidak ditemukan!'); window.location='index.php';</script>";
    exit();
}

// Ambil data untuk dropdown
$guru = mysqli_query($conn, "SELECT * FROM guru ORDER BY nama_guru ASC");
$kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
$mapel = mysqli_query($conn, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");

$pesan_swal = "";

if(isset($_POST['submit'])){
    $id_guru     = mysqli_real_escape_string($conn, $_POST['id_guru']);
    $id_kelas    = mysqli_real_escape_string($conn, $_POST['id_kelas']);
    $id_mapel    = mysqli_real_escape_string($conn, $_POST['id_mapel']);
    $hari        = mysqli_real_escape_string($conn, $_POST['hari']);
    $jam_mulai   = mysqli_real_escape_string($conn, $_POST['jam_mulai']);
    $jam_selesai = mysqli_real_escape_string($conn, $_POST['jam_selesai']);

    // 1. Cek apakah GURU yang sama sudah mengajar di kelas lain pada hari dan jam yang beririsan (Kecuali jadwal miliknya sendiri)
    $cek_bentrok_guru = mysqli_query($conn, "SELECT * FROM jadwal_mengajar 
        WHERE id_guru = '$id_guru' 
        AND hari = '$hari' 
        AND id_jadwal != '$id'
        AND (
            ('$jam_mulai' >= jam_mulai AND '$jam_mulai' < jam_selesai) OR 
            ('$jam_selesai' > jam_mulai AND '$jam_selesai' <= jam_selesai) OR 
            ('$jam_mulai' <= jam_mulai AND '$jam_selesai' >= jam_selesai)
        )");

    // 2. Cek apakah KELAS yang sama sudah ada jadwal pelajaran di hari dan jam yang beririsan (Kecuali jadwal miliknya sendiri)
    $cek_bentrok_kelas = mysqli_query($conn, "SELECT * FROM jadwal_mengajar 
        WHERE id_kelas = '$id_kelas' 
        AND hari = '$hari' 
        AND id_jadwal != '$id'
        AND (
            ('$jam_mulai' >= jam_mulai AND '$jam_mulai' < jam_selesai) OR 
            ('$jam_selesai' > jam_mulai AND '$jam_selesai' <= jam_selesai) OR 
            ('$jam_mulai' <= jam_mulai AND '$jam_selesai' >= jam_selesai)
        )");

    if (mysqli_num_rows($cek_bentrok_guru) > 0) {
        $pesan_swal = "Swal.fire({
            icon: 'error',
            title: 'Jadwal Guru Bentrok!',
            text: 'Guru tersebut sudah memiliki jadwal mengajar di kelas lain pada hari dan jam yang sama!',
            confirmButtonColor: '#3b82f6',
            background: '#1e293b',
            color: '#fff'
        });";
    } elseif (mysqli_num_rows($cek_bentrok_kelas) > 0) {
        $pesan_swal = "Swal.fire({
            icon: 'error',
            title: 'Ruang Kelas Bentrok!',
            text: 'Ruang kelas tersebut sudah terisi jadwal pelajaran pada hari dan jam yang sama!',
            confirmButtonColor: '#3b82f6',
            background: '#1e293b',
            color: '#fff'
        });";
    } else {
        // Jika aman, lakukan UPDATE ke database
        $query = mysqli_query($conn, "UPDATE jadwal_mengajar SET 
            id_guru='$id_guru', 
            id_kelas='$id_kelas', 
            id_mapel='$id_mapel', 
            hari='$hari', 
            jam_mulai='$jam_mulai', 
            jam_selesai='$jam_selesai' 
            WHERE id_jadwal='$id'");

        if($query){
            $pesan_swal = "Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data jadwal mengajar telah berhasil diperbarui.',
                confirmButtonColor: '#3b82f6',
                background: '#1e293b',
                color: '#fff',
                timer: 3000,
                timerProgressBar: true
            }).then(() => {
                window.location.href = 'index.php';
            });";
        } else {
            $pesan_swal = "Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Gagal memperbarui data jadwal mengajar ke database.',
                confirmButtonColor: '#3b82f6',
                background: '#1e293b',
                color: '#fff'
            });";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Jadwal Mengajar | Dashboard Petugas TU</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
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
            padding: 20px; display: flex; align-items: center; justify-content: center; height: 100px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }
        
        .logo-sidebar {
            width: 70px !important; height: auto !important; object-fit: contain;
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

        .topbar {
            margin-left: 240px; 
            background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; 
            height: 65px; display: flex; align-items: center; justify-content: flex-end; padding: 0 40px; 
            box-shadow: 0 4px 12px rgba(12, 30, 54, 0.15); border-left: 1px solid rgba(255, 255, 255, 0.05);
            position: relative; z-index: 10;
        }
        .topbar .user-info { color: #ffffff !important; font-size: 13px; font-weight: 500; letter-spacing: 0.3px; }
        .topbar .user-info i { color: #00b0ff !important; } 

        .content { margin-left: 240px; padding: 40px; background: transparent !important; position: relative; z-index: 2; }

        .card-custom {
            background: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(20px);
            border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.6); max-width: 750px; margin: auto;
        }

        .header-form { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
        .icon-circle { 
            width: 55px; height: 55px; background: #00b0ff; color: white; 
            display: flex; align-items: center; justify-content: center; border-radius: 16px; font-size: 22px; 
            box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3);
        }
        .header-form h3 { font-weight: 700; color: #0f172a; font-size: 22px; margin: 0; letter-spacing: -0.5px; }
        .header-form p { color: #64748b; font-size: 13.5px; margin-top: 3px; }

        .form-label { font-weight: 600; color: #334155; margin-bottom: 8px; font-size: 13px; }
        .form-control, .form-select { 
            border-radius: 10px; padding: 12px 16px; border: 1px solid #cbd5e1; 
            transition: 0.3s; background: #ffffff; font-size: 14px; color: #1e293b;
        }
        .form-control:focus, .form-select:focus { 
            box-shadow: 0 0 0 0.25rem rgba(0, 176, 255, 0.15); border-color: #00b0ff; background: #fff; outline: none;
        }

        .btn-update { 
            background: #00b0ff; border: none; padding: 12px 25px; border-radius: 10px; 
            font-weight: 600; font-size: 14px; color: white; transition: 0.2s; display: flex; justify-content: center; align-items: center;
        }
        .btn-update:hover { background: #0091ea; color: white; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 176, 255, 0.2); }
        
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
        <div class="header-form">
            <div class="icon-circle">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <h3>Edit Jadwal Mengajar</h3>
                <p>Sesuaikan waktu dan tenaga pengajar</p>
            </div>
        </div>

        <form method="POST">
            <div class="row mb-4">
                <div class="col-md-6">
                    <label class="form-label">Pilih Guru</label>
                    <select name="id_guru" class="form-select" required>
                        <?php while($g = mysqli_fetch_array($guru)){ ?>
                        <option value="<?= $g['id_guru']; ?>" <?= $g['id_guru'] == $d['id_guru'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g['nama_guru']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pilih Kelas</label>
                    <select name="id_kelas" class="form-select" required>
                        <?php while($k = mysqli_fetch_array($kelas)){ ?>
                        <option value="<?= $k['id_kelas']; ?>" <?= $k['id_kelas'] == $d['id_kelas'] ? 'selected' : '' ?>>
                            Kelas <?= htmlspecialchars($k['nama_kelas']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Mata Pelajaran</label>
                <select name="id_mapel" class="form-select" required>
                    <?php while($m = mysqli_fetch_array($mapel)){ ?>
                    <option value="<?= $m['id_mapel']; ?>" <?= $m['id_mapel'] == $d['id_mapel'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nama_mapel']); ?>
                    </option>
                    <?php } ?>
                </select>
            </div>

            <div class="row mb-5">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Hari</label>
                    <select name="hari" class="form-select" required>
                        <option value="Senin" <?= $d['hari'] == 'Senin' ? 'selected' : '' ?>>Senin</option>
                        <option value="Selasa" <?= $d['hari'] == 'Selasa' ? 'selected' : '' ?>>Selasa</option>
                        <option value="Rabu" <?= $d['hari'] == 'Rabu' ? 'selected' : '' ?>>Rabu</option>
                        <option value="Kamis" <?= $d['hari'] == 'Kamis' ? 'selected' : '' ?>>Kamis</option>
                        <option value="Jumat" <?= $d['hari'] == 'Jumat' ? 'selected' : '' ?>>Jumat</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" value="<?= htmlspecialchars($d['jam_mulai']); ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" value="<?= htmlspecialchars($d['jam_selesai']); ?>" required>
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" name="submit" class="btn btn-update flex-grow-1">
                    <i class="fa-solid fa-rotate me-2"></i> Update Data Jadwal Mengajar
                </button>
                <a href="index.php" class="btn btn-back px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php if(isset($pesan_swal) && $pesan_swal != ""): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            <?php echo $pesan_swal; ?>
        });
    </script>
<?php endif; ?>

</body>
</html>