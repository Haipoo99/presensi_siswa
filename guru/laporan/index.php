<?php
include '../auth_guru.php'; 
include '../../config/koneksi.php';

$username = $_SESSION['guru_username'];
$get_guru = mysqli_query($conn, "SELECT guru.id_guru, guru.nama_guru FROM guru JOIN pengguna ON guru.id_pengguna = pengguna.id_pengguna WHERE pengguna.username='$username' LIMIT 1");
$row_g = mysqli_fetch_array($get_guru);
$id_guru_aktif = $row_g ? $row_g['id_guru'] : 0;

// AMBIL LIST KELAS AMAN (Untuk mencegah error undefined variable)
$query_list_kelas = mysqli_query($conn, "SELECT DISTINCT k.id_kelas, k.nama_kelas 
                                         FROM jadwal_mengajar j 
                                         JOIN kelas k ON j.id_kelas = k.id_kelas 
                                         WHERE j.id_guru = '$id_guru_aktif'");

$default_kelas = mysqli_fetch_array(mysqli_query($conn, "SELECT id_kelas FROM jadwal_mengajar WHERE id_guru='$id_guru_aktif' LIMIT 1"));
$id_kelas_pilihan = isset($_GET['id_kelas']) ? $_GET['id_kelas'] : ($default_kelas ? $default_kelas['id_kelas'] : 0);

$id_kelas_wali = null;
$query_wali = mysqli_query($conn, "SELECT id_kelas FROM jadwal_mengajar WHERE id_guru = '$id_guru_aktif' AND id_mapel IN (SELECT id_mapel FROM mata_pelajaran WHERE nama_mapel LIKE '%Paket%') LIMIT 1");
if($query_wali && mysqli_num_rows($query_wali) > 0){
    $data_wali = mysqli_fetch_array($query_wali);
    $id_kelas_wali = $data_wali['id_kelas'];
}

$list_id_mapel_wali = [];
$query_mapel_wali = mysqli_query($conn, "SELECT id_mapel FROM mata_pelajaran WHERE nama_mapel LIKE '%Paket%'");
while($row = mysqli_fetch_array($query_mapel_wali)) { $list_id_mapel_wali[] = $row['id_mapel']; }

$query_def_mapel = mysqli_query($conn, "SELECT id_mapel FROM jadwal_mengajar WHERE id_guru='$id_guru_aktif' AND id_kelas='$id_kelas_pilihan' LIMIT 1");
$def_mapel = mysqli_fetch_array($query_def_mapel);
$id_mapel_filter = ($id_kelas_wali !== null && $id_kelas_pilihan == $id_kelas_wali) ? (isset($_GET['id_mapel_filter']) ? $_GET['id_mapel_filter'] : ($def_mapel ? $def_mapel['id_mapel'] : '')) : ($def_mapel ? $def_mapel['id_mapel'] : '');

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$jumlah_hari = cal_days_in_month(CAL_GREGORIAN, (int)$bulan, (int)$tahun);

$row_nk = mysqli_fetch_array(mysqli_query($conn, "SELECT nama_kelas FROM kelas WHERE id_kelas='$id_kelas_pilihan'"));
$nama_kelas_judul = $row_nk ? $row_nk['nama_kelas'] : "Belum Ada Kelas";

$is_wali = ($id_kelas_wali !== null && $id_kelas_pilihan == $id_kelas_wali);
$filter_exclude_paket = !empty($list_id_mapel_wali) ? "AND e.id_mapel NOT IN (" . implode(',', $list_id_mapel_wali) . ")" : "";
$catatan_query = $is_wali ? 
    "(SELECT GROUP_CONCAT(CONCAT('<b>[', m.nama_mapel, ']</b>: ', e.keterangan) SEPARATOR '<br>') 
     FROM evaluasi_aktivitas e JOIN mata_pelajaran m ON e.id_mapel = m.id_mapel 
     WHERE e.id_siswa = s.id_siswa $filter_exclude_paket) as catatan_gabungan" : "'' as catatan_gabungan";

$query_siswa = mysqli_query($conn, "SELECT s.*, $catatan_query FROM siswa s WHERE s.id_kelas='$id_kelas_pilihan' ORDER BY s.nama_siswa ASC");
?>

<html lang="id">
<head>
    <title>Laporan Absensi | Dashboard Guru</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 30%, #f1f5f9 70%, #dbeafe 100%) !important;
            background-attachment: fixed !important;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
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
            padding: 20px; display: flex; align-items: center; justify-content: center; height: 100px; border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }
        
        .logo-sidebar {
            width: 70px !important; height: auto !important; object-fit: contain; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
        }

        .sidebar .menu-group { padding-top: 15px; }
        .sidebar a { display: flex; align-items: center; gap: 15px; color: #6e84a1; padding: 14px 25px; text-decoration: none; font-weight: 500; font-size: 14px; transition: 0.2s; }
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

        .content { margin-left: 240px; padding: 40px; position: relative; z-index: 2; }

        .card-custom {
            background: rgba(255, 255, 255, 0.8) !important; backdrop-filter: blur(20px);
            border-radius: 20px; padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .filter-box {
            background: #ffffff; padding: 25px; border-radius: 16px;
            border: 1px solid #e2e8f0; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        .form-label { font-size: 13px; color: #475569; }
        .form-select, .form-control { border-radius: 10px; font-size: 14px; padding: 10px 15px; border-color: #cbd5e1; }
        .form-select:focus, .form-control:focus { border-color: #00b0ff; box-shadow: 0 0 0 0.25rem rgba(0, 176, 255, 0.15); outline: none; }

        .table-responsive { border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        .table-matrix { margin: 0; }
        .table-matrix thead th { background: #0f172a; color: white; text-align: center; padding: 12px 4px; font-size: 12px; border: 1px solid #1e293b; font-weight: 600; }
        .table-matrix tbody td { padding: 10px 6px; font-size: 13px; border: 1px solid #e2e8f0; text-align: center; font-weight: 600; background: #ffffff; }
        
        .cell-h { background-color: #10b981 !important; color: white !important; font-size: 11px; } 
        .cell-s { background-color: #0ea5e9 !important; color: white !important; font-size: 11px; } 
        .cell-i { background-color: #f59e0b !important; color: white !important; font-size: 11px; } 
        .cell-a { background-color: #ef4444 !important; color: white !important; font-size: 11px; } 
        .cell-empty { background-color: #f8fafc !important; color: #94a3b8 !important; } 
        
        .bg-rekap-header { background: #1e293b !important; color: #fff !important; }
        .bg-rekap-col { background: #f8fafc !important; font-weight: 700 !important; }
        
        .bg-footer-total { background: #f1f5f9 !important; font-weight: 700 !important; color: #0f172a; }
        .cell-total-hari { background-color: #f8fafc; color: #0f172a; font-size: 12px; }

        h2.main-title { font-weight: 800; color: #0f172a; text-align: center; margin-bottom: 5px; font-size: 26px; letter-spacing: -0.5px;}
        h4.sub-title { font-weight: 600; color: #00b0ff; text-align: center; margin-bottom: 35px; font-size: 16px;}
        
        .btn-excel { background: #10b981; color: white; border: none; font-weight: 600; padding: 14px 25px; border-radius: 12px; font-size: 15px; transition: 0.2s; display: inline-flex; align-items: center; justify-content: center; width: 100%; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2); }
        .btn-excel:hover { background: #059669; color: white; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <img src="../../assets/logo-sekolah.png" alt="Logo Sekolah" class="logo-sidebar">
    </div>
    <div class="menu-group">
        <a href="../dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="../presensi/index.php"><i class="fa-solid fa-clipboard-check"></i> Input Presensi</a>
        <a href="index.php" class="active"><i class="fa-solid fa-file-lines"></i> Laporan Bulanan</a>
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
    
    <?php
    $months = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
    ?>

    <h2 class="main-title" id="judul-laporan-utama">LAPORAN ABSENSI KELAS <?= strtoupper($nama_kelas_judul); ?></h2>
    <h4 class="sub-title" id="sub-judul-laporan"><?= strtoupper($months[$bulan]); ?> <?= $tahun; ?></h4>

    <div class="card-custom">
        <div class="filter-box">
            <form method="GET" action="index.php">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold"><?php echo ($id_kelas_wali !== null) ? "Kelas" : "Pilih Kelas"; ?></label>
                        <?php if ($id_kelas_wali !== null): ?>
                            <input type="text" class="form-control bg-light" value="Kelas <?= $nama_kelas_judul ?>" readonly>
                            <input type="hidden" name="id_kelas" value="<?= $id_kelas_pilihan ?>">
                        <?php else: ?>
                            <select name="id_kelas" class="form-select" onchange="this.form.submit()" required>
                                <?php 
                                mysqli_data_seek($query_list_kelas, 0);
                                while($lk = mysqli_fetch_array($query_list_kelas)) {
                                    $sel_kelas = ($id_kelas_pilihan == $lk['id_kelas']) ? 'selected' : '';
                                    echo "<option value='".$lk['id_kelas']."' $sel_kelas>Kelas ".$lk['nama_kelas']."</option>";
                                }
                                ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <?php if ($id_kelas_wali !== null && $id_kelas_pilihan == $id_kelas_wali): ?>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Mata Pelajaran</label>
                            <select name="id_mapel_filter" class="form-select" onchange="this.form.submit()" required>
                                <?php 
                                $query_mapel_kelas = mysqli_query($conn, "SELECT DISTINCT m.id_mapel, m.nama_mapel FROM jadwal_mengajar j JOIN mata_pelajaran m ON j.id_mapel = m.id_mapel WHERE j.id_kelas='$id_kelas_pilihan'");
                                while($m = mysqli_fetch_array($query_mapel_kelas)) {
                                    $selected = ($id_mapel_filter == $m['id_mapel']) ? 'selected' : '';
                                    echo "<option value='".$m['id_mapel']."' $selected>".$m['nama_mapel']."</option>";
                                }
                                ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="id_mapel_filter" value="<?= $id_mapel_filter ?>">
                    <?php endif; ?>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Pilih Bulan</label>
                        <select name="bulan" class="form-select" onchange="this.form.submit()">
                            <?php foreach ($months as $m_val => $m_name) {
                                $selected = ($bulan == $m_val) ? 'selected' : '';
                                echo "<option value='$m_val' $selected>$m_name</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Tahun</label>
                        <input type="number" name="tahun" class="form-control" value="<?= $tahun; ?>" onchange="this.form.submit()">
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-matrix align-middle m-0" id="tabel-matriks-absensi">
                <thead>
                    <tr>
                        <th rowspan="2" width="3%" style="vertical-align:middle;">No</th>
                        <th rowspan="2" width="20%" style="vertical-align:middle; text-align:left; padding-left:15px;">Nama Siswa</th>
                        <th colspan="<?= $jumlah_hari; ?>" style="letter-spacing: 1px;">TANGGAL</th>
                        <th colspan="3" class="bg-rekap-header">Jumlah</th>
                    </tr>
                    <tr>
                        <?php for($tgl=1; $tgl<=$jumlah_hari; $tgl++) { echo "<th style='width:24px;'>$tgl</th>"; } ?>
                        <th class="bg-rekap-header" style="width:30px;">S</th>
                        <th class="bg-rekap-header" style="width:30px;">I</th>
                        <th class="bg-rekap-header" style="width:30px;">A</th>
                    </tr>
                </thead>
                <tbody id="isi-tabel">
                    <?php 
                    $no = 1;
                    $total_hadir_per_tanggal = array_fill(1, $jumlah_hari, 0);
                    while($s = mysqli_fetch_array($query_siswa)) { 
                        $c_s = 0; $c_i = 0; $c_a = 0;
                        $is_mapel_paket = in_array($id_mapel_filter, $list_id_mapel_wali);
                        $tampilkan_tombol = (!empty($s['catatan_gabungan']) && $is_wali && !$is_mapel_paket);
                    ?>
                    <tr>
                        <td class="text-muted fw-bold"><?= $no++; ?></td>
                        <td class="text-start ps-3">
                            <?= htmlspecialchars($s['nama_siswa']); ?>
                            <?php if($tampilkan_tombol): ?>
                                <button type="button" class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#modalCatatan<?= $s['id_siswa']; ?>">
                                    <i class="fa-solid fa-comment-dots"></i>
                                </button>
                            <?php endif; ?>
                        </td>
                        <?php 
                        for($tgl=1; $tgl<=$jumlah_hari; $tgl++) { 
                            $tgl_format = str_pad($tgl, 2, '0', STR_PAD_LEFT);
                            $full_date = "$tahun-$bulan-$tgl_format";
                            
                            // LOGIKA AMAN UNTUK GURU MAPEL & WALI:
                            // Jika Guru Wali, ambil semua absensi di kelas itu tanpa filter id_guru.
                            // Jika Guru Mapel, ambil presensi berdasarkan id_guru DAN id_mapel. Jika id_mapel kosong, fallback ke id_guru saja.
                            if ($is_wali) {
                                $sql_cek = "SELECT status_hadir FROM presensi WHERE id_siswa='$s[id_siswa]' AND tanggal='$full_date' LIMIT 1";
                            } else {
                                $mapel_cond = !empty($id_mapel_filter) ? "AND id_mapel='$id_mapel_filter'" : "";
                                $sql_cek = "SELECT status_hadir FROM presensi WHERE id_siswa='$s[id_siswa]' AND tanggal='$full_date' AND id_guru='$id_guru_aktif' $mapel_cond LIMIT 1";
                            }
                            
                            $cek = mysqli_query($conn, $sql_cek);
                            $res = mysqli_fetch_array($cek);
                            $st = $res ? substr($res['status_hadir'], 0, 1) : '-';
                            
                            if($st=='H') $total_hadir_per_tanggal[$tgl]++;
                            if($st=='S') $c_s++; if($st=='I') $c_i++; if($st=='A') $c_a++;
                            echo "<td class='cell-".strtolower($st)."'>$st</td>";
                        } 
                        ?>
                        <td class="bg-rekap-col text-primary"><?= $c_s; ?></td>
                        <td class="bg-rekap-col text-warning"><?= $c_i; ?></td>
                        <td class="bg-rekap-col text-danger"><?= $c_a; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <?php if(mysqli_num_rows($query_siswa) > 0) { ?>
                <tfoot>
                    <tr class="bg-footer-total">
                        <td colspan="2" style="text-align:right; padding-right:15px; border-right: none;">Jumlah Hadir</td>
                        <?php 
                        for($tgl=1; $tgl<=$jumlah_hari; $tgl++) {
                            echo "<td class='cell-total-hari'>" . $total_hadir_per_tanggal[$tgl] . "</td>";
                        }
                        ?>
                        <td colspan="3" class="bg-secondary opacity-25"></td>
                    </tr>
                </tfoot>
                <?php } ?>
            </table>
        </div>

        <div class="mt-4">
            <button class="btn-excel" onclick="exportToExcelPaten()">
                <i class="fa-solid fa-file-excel me-2"></i> Unduh Laporan format Excel (.xls)
            </button>
        </div>
    </div>
</div>

<?php 
mysqli_data_seek($query_siswa, 0); 
while($s = mysqli_fetch_array($query_siswa)) { 
    if(!empty($s['catatan_gabungan'])) { ?>
        <div class="modal fade" id="modalCatatan<?= $s['id_siswa']; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Catatan Evaluasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?= $s['catatan_gabungan']; ?>
                    </div>
                </div>
            </div>
        </div>
<?php } } ?>

<script>
function exportToExcelPaten() {
    const table = document.getElementById("tabel-matriks-absensi").cloneNode(true);
    table.style.tableLayout = "auto";

    table.querySelectorAll('td, th').forEach(cell => {
        cell.style.border = '1px solid #000';
        cell.style.textAlign = 'center';
        cell.style.padding = '5px';
        cell.style.width = '';
        cell.style.minWidth = '';
    });

    table.querySelectorAll('thead th').forEach(th => {
        th.style.backgroundColor = '#0c1e36';
        th.style.color = '#ffffff';
        th.style.fontWeight = 'bold';
    });

    table.querySelectorAll('td.cell-h').forEach(td => { td.style.backgroundColor = '#10b981'; td.style.color = '#ffffff'; });
    table.querySelectorAll('td.cell-s').forEach(td => { td.style.backgroundColor = '#0ea5e9'; td.style.color = '#ffffff'; });
    table.querySelectorAll('td.cell-i').forEach(td => { td.style.backgroundColor = '#f59e0b'; td.style.color = '#ffffff'; });
    table.querySelectorAll('td.cell-a').forEach(td => { td.style.backgroundColor = '#ef4444'; td.style.color = '#ffffff'; });
    
    table.querySelectorAll('tfoot tr').forEach(tr => {
        tr.style.backgroundColor = '#f1f5f9';
        tr.style.fontWeight = 'bold';
    });
    
    const judul = document.getElementById("judul-laporan-utama").innerText;
    const subJudul = document.getElementById("sub-judul-laporan").innerText;

    // AMBIL NAMA KELAS DAN BULAN SECARA DINAMIS UNTUK NAMA FILE EXCEL
    const namaKelasClean = "<?= str_replace(' ', '_', strtoupper($nama_kelas_judul)); ?>";
    const namaBulanClean = "<?= strtoupper($months[$bulan]); ?>";
    const tahunClean = "<?= $tahun; ?>";
    const namaFileExcel = `Laporan_Absensi_${namaKelasClean}_${namaBulanClean}_${tahunClean}.xls`;
    
    const excelTemplate = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
        <head>
            <meta charset="UTF-8">
            <style>
                table { border-collapse: collapse; }
                th, td { border: 1px solid #000; text-align: center; padding: 5px; font-weight: bold; }
                .title { font-size: 16px; font-weight: bold; text-align: center; border: none !important; }
                .subtitle { font-size: 14px; color: #00b0ff; text-align: center; border: none !important; }
            </style>
        </head>
        <body>
            <table>
                <tr><td colspan="35" class="title">${judul}</td></tr>
                <tr><td colspan="35" class="subtitle">${subJudul}</td></tr>
                <tr><td colspan="35" style="border:none; height:10px;"></td></tr>
            </table>
            ${table.outerHTML}
        </body>
        </html>
    `;
    
    const blob = new Blob([excelTemplate], { type: "application/vnd.ms-excel" });
    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = namaFileExcel; // Menggunakan nama file dinamis sesuai kelas dan bulan
    link.click();
}
</script>
</body>
</html>