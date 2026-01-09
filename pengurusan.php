<?php
include 'koneksi.php';

/* Hapus data (opsional) */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM pengurusan WHERE id='$_GET[hapus]'");
    header("Location: pengurusan.php");
    exit;
}

/* Simpan data baru jika perlu (opsional) */
if (isset($_POST['proses'])) {
    $no_daftar = $_POST['no_daftar'];

    // Ambil data dari daftar_ulang
    $q = mysqli_query($conn, "SELECT * FROM daftar_ulang WHERE no_daftar='$no_daftar'");
    $d = mysqli_fetch_assoc($q);

    $nama = $d['nama_pemohon'];
    $kk = $d['kk'];
    $ktp = $d['ktp'];
    $ijazah = $d['ijazah'];

    // Hitung berkas
    if ($kk=='Ada' && $ktp=='Ada' && $ijazah=='Ada') {
        $berkas = 'Lengkap';
        $status = 'Diterima';
        $keterangan = 'OK';
        $pembayaran = 355000;
    } else {
        $berkas = 'Tidak Lengkap';
        $status = 'Ditolak';
        $keterangan = 'Tidak';
        $pembayaran = 0;
    }

    // Simpan ke tabel pengurusan
    mysqli_query($conn, "INSERT INTO pengurusan (
        id, no_daftar, nama_pemohon, berkas, status, keterangan, pembayaran
    ) VALUES (
        '', '$no_daftar', '$nama', '$berkas', '$status', '$keterangan', '$pembayaran'
    )");

    header("Location: pengurusan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengurusan Paspor - Kantor Imigrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #1e3a8a;
            --secondary-blue: #3b82f6;
            --accent-gold: #f59e0b;
            --success-green: #10b981;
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
            background: linear-gradient(135deg, var(--accent-gold), #d97706);
            border: none;
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        }
        .btn-proses:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(245, 158, 11, 0.4);
        }
        .stats-card {
            background: linear-gradient(135deg, var(--success-green), #059669);
            border-radius: 20px;
            color: white;
            text-align: center;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
        }
        .stats-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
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
        .status-diterima { background: var(--success-green) !important; color: white !important; }
        .status-ditolak { background: var(--danger-red) !important; color: white !important; }
        .berkas-lengkap { background: #10b981 !important; color: white !important; }
        .berkas-tidak { background: #f87171 !important; color: white !important; }
        .page-title {
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        @media (max-width: 768px) {
            .main-card {
                margin-top: 80px;
                margin: 20px;
                border-radius: 20px;
            }
            .stats-number { font-size: 2rem; }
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
                <a class="nav-link text-white" href="daftar_ulang.php">← Daftar Ulang</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-5">
        <div class="container">
            <!-- Pendapatan Stats -->
            <div class="row mb-5">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="stats-card h-100">
                        <div class="stats-number">
                            <?php
                            $pendapatan = mysqli_query($conn, "SELECT SUM(pembayaran) AS total FROM pengurusan WHERE status='Diterima'");
                            $dpendapatan = mysqli_fetch_assoc($pendapatan);
                            echo "Rp " . number_format($dpendapatan['total'], 0, ',', '.');
                            ?>
                        </div>
                        <h4 class="mb-0">TOTAL PENDAPATAN</h4>
                        <small>Hari ini</small>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="stats-card h-100" style="background: linear-gradient(135deg, var(--secondary-blue), var(--primary-navy));">
                        <div class="stats-number">
                            <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengurusan WHERE status='Diterima'")) ?>
                        </div>
                        <h4 class="mb-0">DITERIMA</h4>
                        <small>Paspor Baru</small>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 mb-4">
                    <div class="stats-card h-100" style="background: linear-gradient(135deg, var(--danger-red), #dc2626);">
                        <div class="stats-number">
                            <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengurusan WHERE status='Ditolak'")) ?>
                        </div>
                        <h4 class="mb-0">DITOLAK</h4>
                        <small>Berkas Kurang</small>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 col-xl-6">
                    <div class="main-card p-4 p-lg-5">
                        <div class="text-center mb-4">
                            <h2 class="page-title fs-2 fw-bold mb-3">
                                <i class="bi bi-gear-fill"></i> FORM PENGURUSAN
                            </h2>
                            <p class="text-muted">Proses finalisasi berkas dan pembayaran paspor</p>
                        </div>
                        
                        <form method="post">
                            <div class="mb-4">
                                <label class="form-label fs-5">
                                    <i class="bi bi-hash text-primary"></i> No Daftar
                                </label>
                                <select name="no_daftar" class="form-select fs-5" required>
                                    <option value="">-- Pilih No Daftar dari Daftar Ulang --</option>
                                    <?php
                                    $qdaftar = mysqli_query($conn, "SELECT * FROM daftar_ulang ORDER BY id ASC");
                                    while ($r = mysqli_fetch_assoc($qdaftar)) {
                                        echo "<option value='{$r['no_daftar']}'>{$r['no_daftar']} - {$r['nama_pemohon']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="text-center">
                                <button type="submit" name="proses" class="btn btn-proses btn-lg w-100">
                                    <i class="bi bi-check-circle-fill"></i> PROSES PENGURUSAN
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="page-title fs-3 fw-bold mb-0">
                            <i class="bi bi-list-task"></i> DATA PENGURUSAN
                        </h3>
                        <span class="badge bg-primary fs-6 px-4 py-2">
                            <?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pengurusan")) ?> Total Proses
                        </span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-custom">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Daftar</th>
                                    <th>Nama Pemohon</th>
                                    <th>Berkas</th>
                                    <th>Status</th>
                                    <th>Ket.</th>
                                    <th>Bayar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no=1;
                                $data = mysqli_query($conn, "SELECT * FROM pengurusan ORDER BY id ASC");
                                while ($row = mysqli_fetch_assoc($data)) {
                                ?>
                                <tr>
                                    <td><strong><?= $no++ ?></strong></td>
                                    <td><span class="badge bg-primary"><?= $row['no_daftar'] ?></span></td>
                                    <td><strong><?= $row['nama_pemohon'] ?></strong></td>
                                    <td>
                                        <span class="badge <?= $row['berkas']=='Lengkap' ? 'berkas-lengkap' : 'berkas-tidak' ?> fs-6 px-3">
                                            <?= $row['berkas'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $row['status']=='Diterima' ? 'status-diterima' : 'status-ditolak' ?> fs-5 px-4 py-2">
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $row['keterangan']=='OK' ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $row['keterangan'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if($row['pembayaran'] > 0): ?>
                                            <span class="badge bg-success fs-6 px-3">Rp <?= number_format($row['pembayaran'], 0, ',', '.') ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary fs-6">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?hapus=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data <?= $row['nama_pemohon'] ?>?')">
                                            <i class="bi bi-trash"></i> Hapus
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
                <a href="index.php" class="btn btn-outline-light btn-lg px-5 py-3">
                    <i class="bi bi-arrow-left"></i> KEMBALI KE BERANDA
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
