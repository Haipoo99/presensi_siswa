<?php
include '../auth_admin.php'; 
include '../../config/koneksi.php';

$id = mysqli_real_escape_string($conn, $_GET['id']);

$data = mysqli_query($conn, 
"SELECT guru.*, pengguna.username 
 FROM guru 
 JOIN pengguna ON guru.id_pengguna = pengguna.id_pengguna 
 WHERE guru.id_guru='$id'"
);
$d = mysqli_fetch_array($data);

if (!$d) {
    echo "<script>alert('Data guru tidak ditemukan!'); window.location='index.php';</script>";
    exit();
}

$id_pengguna = $d['id_pengguna'];
$swal_error = "";

if(isset($_POST['submit'])){
    $nip = mysqli_real_escape_string($conn, $_POST['nip']); 
    $nama_guru = mysqli_real_escape_string($conn, $_POST['nama_guru']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    // Cek duplikat NIP, Nama, atau Username pada guru/pengguna LAIN
    $cek_nip = mysqli_query($conn, "SELECT * FROM guru WHERE nip='$nip' AND id_guru != '$id'");
    $cek_nama = mysqli_query($conn, "SELECT * FROM guru WHERE nama_guru='$nama_guru' AND id_guru != '$id'");
    $cek_user = mysqli_query($conn, "SELECT * FROM pengguna WHERE username='$username' AND id_pengguna != '$id_pengguna'");
    
    if (mysqli_num_rows($cek_nip) > 0) {
        $swal_error = "NIP tersebut sudah digunakan oleh guru lain!";
    } elseif (mysqli_num_rows($cek_nama) > 0) {
        $swal_error = "Nama Guru tersebut sudah terdaftar pada data lain!";
    } elseif (mysqli_num_rows($cek_user) > 0) {
        $swal_error = "Username tersebut sudah digunakan oleh akun lain!";
    } else {
        // 1. Update ke tabel guru
        $update_guru = mysqli_query($conn, "UPDATE guru SET 
            nip='$nip', 
            nama_guru='$nama_guru', 
            jenis_kelamin='$jenis_kelamin' 
            WHERE id_guru='$id'");

        if($update_guru) {
            // 2. Update ke tabel pengguna
            if(empty($_POST['password'])){
                $update_user = mysqli_query($conn, "UPDATE pengguna SET username='$username' WHERE id_pengguna='$id_pengguna'");
            } else {
                $password = md5($_POST['password']);
                $update_user = mysqli_query($conn, "UPDATE pengguna SET username='$username', password='$password' WHERE id_pengguna='$id_pengguna'");
            }

            if($update_user) {
                $_SESSION['sukses'] = "Data guru dan akun pengguna telah berhasil diperbarui.";
                header("Location: index.php");
                exit();
            } else {
                $swal_error = "Gagal memperbarui akun pengguna.";
            }
        } else {
            $swal_error = "Gagal memperbarui profil data guru.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Guru | Dashboard Petugas TU</title>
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

        .header-form { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
        
        .icon-circle { 
            width: 55px; height: 55px; background: #00b0ff; color: white; 
            display: flex; align-items: center; justify-content: center; 
            border-radius: 16px; font-size: 22px; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3);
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

        .eye-toggle {
            position: absolute; top: 50%; right: 15px; transform: translateY(-50%);
            cursor: pointer; color: #94a3b8; font-size: 16px; z-index: 10;
        }
        .eye-toggle:hover { color: #00b0ff; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../../assets/logo-sekolah.png" alt="Logo Sekolah" class="logo-sidebar">
    </div>
    <div class="menu-group">
        <a href="../dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="index.php" class="active"><i class="fa-solid fa-chalkboard-user"></i> Kelola Guru</a>
        <a href="../kelas/index.php"><i class="fa-solid fa-school"></i> Kelola Kelas</a>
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
        <div class="header-form">
            <div class="icon-circle">
                <i class="fa-solid fa-user-gear"></i>
            </div>
            <div>
                <h3>Edit Data Guru</h3>
                <p>Perbarui data profil atau kredensial akun pendidik</p>
            </div>
        </div>

        <form method="POST">
            <div class="mb-4">
                <label class="form-label">NIP (Nomor Induk Pegawai)</label>
                <!-- Atribut maxlength="18" ditambahkan di sini -->
                <input type="text" name="nip" class="form-control" 
                       value="<?= htmlspecialchars($d['nip']); ?>" 
                       maxlength="18"
                       placeholder="Masukkan maksimal 18 digit NIP" 
                       inputmode="numeric" pattern="[0-9\-]*" 
                       oninput="this.value = this.value.replace(/[^0-9\-]/g, '')" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Lengkap Guru</label>
                <input type="text" name="nama_guru" class="form-control" value="<?= htmlspecialchars($d['nama_guru']); ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="Laki-laki" <?= $d['jenis_kelamin']=='Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $d['jenis_kelamin']=='Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($d['username']); ?>" required>
            </div>

            <div class="mb-5">
                <label class="form-label">Password</label>
                <div class="position-relative">
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password" style="padding-right: 45px;">
                    <i class="fa-regular fa-eye eye-toggle" id="togglePassword"></i>
                </div>
                <small class="text-muted mt-1 d-block" style="font-size: 11px;">*Biarkan kosong jika password tetap sama</small>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" name="submit" class="btn btn-update flex-grow-1">
                    <i class="fa-solid fa-rotate me-2"></i> Update Data Guru
                </button>
                <a href="index.php" class="btn btn-back px-4">Batal</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Password Visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('passwordInput');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    // Trigger SweetAlert HANYA jika ada error validasi duplikat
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