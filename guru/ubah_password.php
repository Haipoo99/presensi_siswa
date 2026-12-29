<?php
session_name("PRESENSI_SDN4_PEMECUTAN");
session_start();
include 'auth_guru.php'; 
include '../config/koneksi.php';

$pesan_swal = "";
$username_guru = $_SESSION['guru_username'] ?? '';

// Ambil id_pengguna guru yang sedang login
$query_user = mysqli_query($conn, "SELECT p.id_pengguna, p.password FROM pengguna p WHERE p.username = '$username_guru' LIMIT 1");
$data_user = mysqli_fetch_assoc($query_user);
$id_pengguna = $data_user['id_pengguna'] ?? '';

if(isset($_POST['submit'])){
    $password_lama       = $_POST['password_lama'];
    $password_baru       = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if($data_user){
        // Validasi password lama (Mendukung MD5 atau Plain Text)
        if(md5($password_lama) === $data_user['password'] || $password_lama === $data_user['password']){
            if($password_baru === $konfirmasi_password){
                // Batasan minimal karakter dihapus, password bebas diubah
                $password_final = md5($password_baru); 
                $update = mysqli_query($conn, "UPDATE pengguna SET password = '$password_final' WHERE id_pengguna = '$id_pengguna'");

                if($update){
                    $pesan_swal = "Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Password akun Anda berhasil diperbarui.',
                        confirmButtonColor: '#3b82f6',
                        background: '#1e293b',
                        color: '#fff',
                        timer: 3000,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = 'dashboard.php';
                    });";
                } else {
                    $pesan_swal = "Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat memperbarui password.',
                        confirmButtonColor: '#3b82f6',
                        background: '#1e293b',
                        color: '#fff'
                    });";
                }
            } else {
                $pesan_swal = "Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian!',
                    text: 'Konfirmasi password baru tidak cocok.',
                    confirmButtonColor: '#3b82f6',
                    background: '#1e293b',
                    color: '#fff'
                });";
            }
        } else {
            $pesan_swal = "Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Password lama yang Anda masukkan salah.',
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
    <title>Ubah Password | Dashboard Guru</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        body { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important; background-attachment: fixed !important; font-family: 'Inter', sans-serif; overflow-x: hidden; position: relative; margin: 0; min-height: 100vh; }
        .sidebar { width: 240px; height: 100vh; background: #0c1e36; position: fixed; padding-top: 0px; box-shadow: 4px 0 15px rgba(0,0,0,0.05); z-index: 1000; }
        .sidebar-brand { padding: 20px; display: flex; align-items: center; justify-content: center; height: 100px; border-bottom: 1px solid rgba(255, 255, 255, 0.03); }
        .logo-sidebar { width: 70px !important; height: auto !important; }
        .sidebar .menu-group { padding-top: 15px; }
        .sidebar a { display: flex; align-items: center; gap: 15px; color: #6e84a1; padding: 14px 25px; text-decoration: none; font-weight: 500; font-size: 14px; transition: 0.2s; }
        .sidebar a:hover { color: #fff; background: rgba(255,255,255,0.02); }
        .sidebar a.active { background: transparent; color: white; font-weight: 700; }
        .btn-logout-sidebar { display: flex; align-items: center; gap: 10px; background: #ef4444 !important; color: white !important; margin: 30px 20px; border-radius: 6px; justify-content: center; font-weight: 700 !important; font-size: 14px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.15); text-decoration: none; }
        .btn-logout-sidebar:hover { background: #dc2626 !important; }

        .topbar { margin-left: 240px; background: linear-gradient(to right, #00b0ff 0%, #0077e6 40%, #0c1e36 100%) !important; height: 65px; display: flex; align-items: center; justify-content: flex-end; padding: 0 40px; box-shadow: 0 4px 12px rgba(12, 30, 54, 0.15); position: relative; z-index: 10; }
        .topbar .user-info { color: #ffffff !important; font-size: 13px; font-weight: 500; }

        .content { margin-left: 240px; padding: 40px; position: relative; z-index: 2; }
        .card-custom { background: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); border: 1px solid rgba(255, 255, 255, 0.6); max-width: 650px; margin: auto; }
        .header-form { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
        .icon-circle { width: 55px; height: 55px; background: #00b0ff; color: white; display: flex; align-items: center; justify-content: center; border-radius: 16px; font-size: 22px; box-shadow: 0 4px 15px rgba(0, 176, 255, 0.3); }
        .header-form h3 { font-weight: 700; color: #0f172a; font-size: 22px; margin: 0; }
        .header-form p { color: #64748b; font-size: 13.5px; margin-top: 3px; }
        .form-label { font-weight: 600; color: #334155; margin-bottom: 8px; font-size: 13px; }
        .form-control { border-radius: 10px; padding: 12px 16px; border: 1px solid #cbd5e1; background: #ffffff; font-size: 14px; color: #1e293b; }
        .form-control:focus { box-shadow: 0 0 0 0.25rem rgba(0, 176, 255, 0.15); border-color: #00b0ff; background: #fff; outline: none; }
        .btn-save { background: #00b0ff; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 600; font-size: 14px; color: white; display: flex; justify-content: center; align-items: center; }
        .btn-save:hover { background: #0091ea; color: white; transform: translateY(-2px); }
        .btn-back { background: #f1f5f9; color: #475569; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; display: inline-flex; justify-content: center; align-items: center; }
        .btn-back:hover { background: #e2e8f0; color: #1e293b; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../assets/logo-sekolah.png" alt="Logo Sekolah" class="logo-sidebar" width="70">
    </div>
    <div class="menu-group">
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="presensi/index.php"><i class="fa-solid fa-clipboard-check"></i> Input Presensi</a>
        <a href="laporan/index.php"><i class="fa-solid fa-file-lines"></i> Laporan Bulanan</a>
        <a href="ubah_password.php" class="active"><i class="fa-solid fa-key"></i> Ubah Password</a>
    </div>
    <a href="../auth/logout.php" class="btn-logout-sidebar"><i class="fa-solid fa-power-off"></i> Logout</a>
</div>

<div class="topbar">
    <div class="user-info">
        <i class="fa-regular fa-user me-2"></i>Guru (<?= htmlspecialchars($_SESSION['guru_username'] ?? 'Guru'); ?>)
    </div>
</div>

<div class="content">
    <div class="card-custom">
        <div class="header-form">
            <div class="icon-circle"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <h3>Ubah Password Akun</h3>
                <p>Perbarui sandi akun Anda secara berkala untuk menjaga keamanan sistem</p>
            </div>
        </div>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Password Lama</label>
                <input type="password" name="password_lama" class="form-control" placeholder="Masukkan password lama Anda" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password_baru" class="form-control" placeholder="Masukkan password baru Anda" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru Anda" required>
            </div>
            <div class="d-flex gap-3">
                <button type="submit" name="submit" class="btn btn-save flex-grow-1"><i class="fa-solid fa-floppy-disk me-2"></i> Simpan Password Baru</button>
                <a href="dashboard.php" class="btn btn-back px-4">Batal</a>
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