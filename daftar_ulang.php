<?php
include 'koneksi.php';

/* Fungsi nomor antrian */
function getNextAntrian($tanggal) {
    global $conn;
    $q = mysqli_query($conn, "SELECT MAX(no_antrian) AS max FROM daftar_ulang WHERE tanggal='$tanggal'");
    $d = mysqli_fetch_assoc($q);
    return $d['max'] + 1;
}

/* SIMPAN DATA DAFTAR ULANG */
if (isset($_POST['proses'])) {
    $no_daftar = $_POST['no_daftar'];

    // Ambil data pendaftaran awal
    $qdata = mysqli_query($conn, "SELECT * FROM daftar WHERE no_daftar='$no_daftar'");
    $ddata = mysqli_fetch_assoc($qdata);

    $nama = $ddata['nama_pemohon'];
    $hari = $ddata['hari'];
    $tanggal = $ddata['tanggal'];
    $jam = $ddata['jam'];

    $keperluan = $_POST['keperluan'];
    $ktp = $_POST['ktp'];
    $kk = $_POST['kk'];
    $ijazah = $_POST['ijazah'];

    // Cek kapasitas maksimal per hari
    $qcap = mysqli_query($conn, "SELECT COUNT(*) AS total FROM daftar_ulang WHERE tanggal='$tanggal'");
    $dcap = mysqli_fetch_assoc($qcap);
    if ($dcap['total'] >= 5) {
        echo "<div class='alert alert-danger text-center'>Gagal: Kuota hari ini sudah penuh.</div>";
        exit;
    }

    // Logika Keterangan & No Antrian
    if ($ktp == 'Ada' && $kk == 'Ada' && $ijazah == 'Ada') {
        $keterangan = 'OK';
        $no_antrian = getNextAntrian($tanggal);
    } else {
        $keterangan = 'Tidak';
        $no_antrian = 0;
    }

    // Simpan ke database
    mysqli_query($conn, "INSERT INTO daftar_ulang (
        id, no_daftar, nama_pemohon, keperluan, hari, tanggal, jam, ktp, kk, ijazah, keterangan, no_antrian
    ) VALUES (
        '', '$no_daftar', '$nama', '$keperluan', '$hari', '$tanggal', '$jam', '$ktp', '$kk', '$ijazah', '$keterangan', '$no_antrian'
    )");

    header("Location: daftar_ulang.php");
    exit;
}

/* HAPUS DATA */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM daftar_ulang WHERE id='$_GET[hapus]'");
    header("Location: daftar_ulang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang Paspor - Kantor Imigrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #1e3a8a;
            --secondary-blue: #3b82f6;
            --accent-gold: #f59e0b;
            --success-green: #10b981;
            --warning-orange: #f59e0b;
            --danger-red: #ef4444;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --shadow-lg: 0 20px 40px rgba(0, 0, 0, 0.1);
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.25);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        .main-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-lg);
            margin-top: 100px;
        }
        .form-label {
            font-weight: 600;
            color: var(--primary-navy);
            margin-bottom: 0.75rem;
        }
        .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        .form-select:focus {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        .btn-proses {
            background: linear-gradient(135deg, var(--success-green), #059669);
            border: none;
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        .btn-proses:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(16, 185, 129, 0.4);
        }
        .table-custom {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        .table thead th {
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-blue));
            color: white;
            font-weight: 600;
            border: none;
            padding: 1.25rem 1rem;
        }
        .table tbody td {
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-color: #f1f5f9;
        }
        .status-ok { background: var(--success-green) !important; color: white !important; }
        .status-tidak { background: var(--danger-red) !important; color: white !important; }
        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            margin: 0 0.25rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-edit { background: #3b82f6; color: white; }
        .btn-hapus { background: var(--danger-red); color: white; }
        .btn-edit:hover, .btn-hapus:hover { transform: translateY(-1px); opacity: 0.9; }
        .page-title {
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .select-custom option {
            padding: 0.5rem;
        }
        @media (max-width: 768px) {
            .main-card {
                margin-top: 80px;
                margin: 20px;
                border-radius: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-white fs-3" href="index.php">
                <i class="bi bi-passport-fill text-warning"></i> IMIGrasi
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="daftar.php">← Daftar Baru</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-5">
        <div class="container">
            <!-- Form Card -->
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="main-card p-4 p-lg-5">
                        <div class="text-center mb-5">
                            <h2 class="page-title fs-1 fw-bold mb-3">
                                <i class="bi bi-arrow-repeat"></i> DAFTAR ULANG PASPOR
                            </h2>
                            <p class="text-muted fs-5">Lengkapi dokumen persyaratan untuk mendapatkan nomor antrian</p>
                        </div>
                        
                        <form method="post">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="bi bi-hash text-primary"></i> No Daftar
                                    </label>
                                    <select name="no_daftar" class="form-select" required>
                                        <option value="">-- Pilih No Daftar --</option>
                                        <?php
                                        $qdaftar = mysqli_query($conn, "SELECT * FROM daftar ORDER BY id ASC");
                                        while ($r = mysqli_fetch_assoc($qdaftar)) {
                                            echo "<option value='{$r['no_daftar']}'>{$r['no_daftar']} - {$r['nama_pemohon']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="bi bi-briefcase text-primary"></i> Keperluan
                                    </label>
                                    <select name="keperluan" class="form-select" required>
                                        <option value="Wisata">🗺️ Wisata</option>
                                        <option value="Bekerja">💼 Bekerja</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="bi bi-card-text text-primary"></i> KTP
                                    </label>
                                    <select name="ktp" class="form-select" required>
                                        <option value="Ada">✅ Ada</option>
                                        <option value="Tidak">❌ Tidak</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="bi bi-people text-primary"></i> KK
                                    </label>
                                    <select name="kk" class="form-select" required>
                                        <option value="Ada">✅ Ada</option>
                                        <option value="Tidak">❌ Tidak</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="bi bi-book text-primary"></i> Ijazah/Akta
                                    </label>
                                    <select name="ijazah" class="form-select" required>
                                        <option value="Ada">✅ Ada</option>
                                        <option value="Tidak">❌ Tidak</option>
                                    </select>
                                </div>
                            </div>

                            <div class="text-center mt-5">
                                <button type="submit" name="proses" class="btn btn-proses btn-lg px-5">
                                    <i class="bi bi-check-circle-fill"></i> PROSES DAFTAR ULANG
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                        <h3 class="page-title fs-3 fw-bold mb-0">
                            <i class="bi bi-list-check"></i> DATA DAFTAR ULANG
                        </h3>
                        <span class="badge bg-success fs-6 px-4 py-2">
                            <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM daftar_ulang")) ?> Total
                        </span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-custom">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Daftar</th>
                                    <th>Nama</th>
                                    <th>Keperluan</th>
                                    <th>Hari</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Ket.</th>
                                    <th>Antrian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no=1;
                                $data=mysqli_query($conn,"SELECT * FROM daftar_ulang ORDER BY tanggal ASC, jam ASC");
                                while($row=mysqli_fetch_assoc($data)){
                                ?>
                                <tr>
                                    <td><strong><?= $no++ ?></strong></td>
                                    <td><span class="badge bg-primary"><?= $row['no_daftar'] ?></span></td>
                                    <td><strong><?= $row['nama_pemohon'] ?></strong></td>
                                    <td>
                                        <span class="badge <?= $row['keperluan']=='Wisata' ? 'bg-info' : 'bg-warning' ?>">
                                            <?= $row['keperluan'] ?>
                                        </span>
                                    </td>
                                    <td><?= $row['hari'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                    <td><strong><?= $row['jam'] ?></strong></td>
                                    <td>
                                        <span class="badge <?= $row['keterangan']=='OK' ? 'status-ok' : 'status-tidak' ?> fs-6">
                                            <?= $row['keterangan'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($row['no_antrian'] > 0): ?>
                                            <span class="badge bg-success fs-6"><?= $row['no_antrian'] ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary fs-6">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_daftar_ulang.php?id=<?= $row['id'] ?>" class="btn btn-edit btn-sm me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?hapus=<?= $row['id'] ?>" class="btn btn-hapus btn-sm" onclick="return confirm('Hapus data <?= $row['nama_pemohon'] ?>?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Back Button -->
            <div class="text-center mt-5 mb-5">
                <a href="index.php" class="btn btn-outline-light btn-lg px-5 py-2">
                    <i class="bi bi-arrow-left"></i> KEMBALI KE BERANDA
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
