<?php
include '../auth_admin.php'; 
include '../../config/koneksi.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id_siswa='$id'");
$d = mysqli_fetch_array($data);

if (!$d) {
    echo "<script>alert('Data siswa tidak ditemukan!'); window.location='index.php';</script>";
    exit();
}

$kelas = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
$swal_error = "";

if(isset($_POST['submit'])){
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama_siswa = mysqli_real_escape_string($conn, $_POST['nama_siswa']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $id_kelas = mysqli_real_escape_string($conn, $_POST['id_kelas']);

    // Cek duplikat NISN atau Nama Siswa pada siswa LAIN
    $cek_nisn = mysqli_query($conn, "SELECT * FROM siswa WHERE nisn='$nisn' AND id_siswa != '$id'");
    $cek_nama = mysqli_query($conn, "SELECT * FROM siswa WHERE nama_siswa='$nama_siswa' AND id_siswa != '$id'");
    
    if (mysqli_num_rows($cek_nisn) > 0) {
        $swal_error = "NISN tersebut sudah digunakan oleh siswa lain!";
    } elseif (mysqli_num_rows($cek_nama) > 0) {
        $swal_error = "Nama siswa tersebut sudah terdaftar pada data lain!";
    } else {
        $query = mysqli_query($conn, "UPDATE siswa SET 
            nisn='$nisn', 
            nama_siswa='$nama_siswa', 
            jenis_kelamin='$jenis_kelamin', 
            id_kelas='$id_kelas' 
            WHERE id_siswa='$id'");

        if($query) {
            $_SESSION['sukses'] = "Data peserta didik atas nama " . $nama_siswa . " berhasil diperbarui.";
            header("Location: index.php");
            exit();
        } else {
            $swal_error = "Gagal memperbarui data siswa ke database.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Siswa | Dashboard Petugas TU</title>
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

        body::before {
            content: ""; position: fixed; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%);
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
            margin-left: 240px; background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; 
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
            border: 1px solid rgba(255, 255, 255, 0.6); max-width: 650px; margin: auto;
        }

        .header-edit { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
        
        .icon-circle { 
            width: 55px; height: 55px; background: #00b0ff; color: white; 
            display: flex; align-items: center; justify-content: center; 
            border-radius: 16px; font-size: 22px; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3);
        }
        
        .header-edit h3 { font-weight: 700; color: #0f172a; font-size: 22px; margin: 0; letter-spacing: -0.5px; }
        .header-edit p { color: #64748b; font-size: 13.5px; margin-top: 3px; }

        .form-label { font-weight: 600; color: #334155; margin-bottom: 8px; font-size: 13px; }
        .form-control, .form-select { 
            border-radius: 10px; padding: 12px 16px; border: 1px solid #cbd5e1; 
            transition: 0.3s; background: #ffffff; font-size: 14px; color: #1e293b;
        }
        .form-control:focus, .form-select:focus { 
            box-shadow: 0 0 0 0.25rem rgba(0, 176, 255, 0.15); border-color: #00b0ff; background: #fff; outline: none;
        }
        .form-control::placeholder { color: #94a3b8; }

        input::-webkit-outer-spin-button, input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number] { -moz-appearance: textfield; }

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
        <a href="../siswa/index.php" class="active"><i class="fa-solid fa-users"></i> Kelola Siswa</a>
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
            <div class="icon-circle">
                <i class="fa-solid fa-user-pen"></i>
            </div>
            <div>
                <h3>Edit Data Siswa</h3>
                <p>Perbarui data pangkalan peserta didik</p>
            </div>
        </div>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label">NISN Siswa</label>
                <!-- Atribut maxlength="10" ditambahkan di sini -->
                <input type="text" name="nisn" class="form-control" 
                       value="<?= htmlspecialchars($d['nisn']); ?>" 
                       maxlength="10"
                       inputmode="numeric" pattern="[0-9]*" 
                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                       placeholder="Masukkan NISN" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Siswa</label>
                <input type="text" name="nama_siswa" class="form-control" 
                       value="<?= htmlspecialchars($d['nama_siswa']); ?>" 
                       placeholder="Nama lengkap siswa" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="Laki-laki" <?= $d['jenis_kelamin']=='Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $d['jenis_kelamin']=='Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="form-label">Pindah / Sesuaikan Kelas</label>
                <select name="id_kelas" class="form-select" required>
                    <?php while($k = mysqli_fetch_array($kelas)){ ?>
                        <option value="<?= $k['id_kelas']; ?>" <?= $k['id_kelas']==$d['id_kelas'] ? 'selected' : '' ?>>
                            Kelas <?= htmlspecialchars($k['nama_kelas']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" name="submit" class="btn btn-update flex-grow-1">
                    <i class="fa-solid fa-rotate me-2"></i> Update Data Siswa
                </button>
                <a href="index.php" class="btn btn-back px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Trigger SweetAlert HANYA untuk pesan error duplikat nama/NISN
    <?php if (!empty($swal_error)): ?>
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memperbarui!',
            text: '<?= $swal_error; ?>',
            confirmButtonColor: '#00b0ff'
        });
    <?php endif; ?>
</script>

</body>
</html>