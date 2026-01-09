<?php
include 'koneksi.php';

/* =====================
   NO DAFTAR OTOMATIS
===================== */
$q = mysqli_query($conn, "SELECT no_daftar FROM daftar ORDER BY id DESC LIMIT 1");
$d = mysqli_fetch_assoc($q);
$urut = $d ? (int) substr($d['no_daftar'], 3) + 1 : 1;
$no_daftar = "DFT" . str_pad($urut, 3, "0", STR_PAD_LEFT);

/* =====================
   TANGGAL & KAPASITAS
===================== */
$tanggal = date('Y-m-d');
$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM daftar WHERE tanggal='$tanggal'");
$d2 = mysqli_fetch_assoc($q2);

if ($d2['total'] >= 5) {
    $tanggal = date('Y-m-d', strtotime('+1 day'));
}

$hari_indo = [
    'Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu',
    'Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu','Sunday'=>'Minggu'
];
$hari = $hari_indo[date('l', strtotime($tanggal))];

/* =====================
   SIMPAN DATA
===================== */
if (isset($_POST['simpan'])) {
    mysqli_query($conn, "INSERT INTO daftar VALUES (
        '',
        '$no_daftar',
        '$_POST[nama]',
        '$hari',
        '$tanggal',
        '$_POST[jam]'
    )");
    header("Location: daftar.php");
}

/* =====================
   HAPUS DATA
===================== */
if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM daftar WHERE id='$_GET[hapus]'");
    header("Location: daftar.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Paspor - Kantor Imigrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #1e3a8a;
            --secondary-blue: #3b82f6;
            --accent-gold: #f59e0b;
            --success-green: #10b981;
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
        .form-control, .form-control[readonly] {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        .form-control:focus {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        .form-control[readonly] {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: var(--primary-navy);
            font-weight: 600;
        }
        .btn-simpan {
            background: linear-gradient(135deg, var(--success-green), #059669);
            border: none;
            border-radius: 12px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }
        .btn-simpan:hover {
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
        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            margin: 0 0.25rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-edit { background: #3b82f6; color: white; }
        .btn-hapus { background: #ef4444; color: white; }
        .btn-edit:hover, .btn-hapus:hover { transform: translateY(-1px); opacity: 0.9; }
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
        </div>
    </nav>

    <div class="container-fluid py-5">
        <div class="container">
            <!-- Form Card -->
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-6">
                    <div class="main-card p-4 p-lg-5">
                        <h2 class="page-title text-center mb-4 fs-2 fw-bold">
                            <i class="bi bi-person-plus-fill"></i> FORM PENDAFTARAN PASPOR
                        </h2>
                        
                        <form method="post">
                            <div class="mb-4">
                                <label class="form-label"><i class="bi bi-hash text-primary"></i> No Daftar</label>
                                <input type="text" class="form-control" value="<?= $no_daftar ?>" readonly>
                            </div>

                            <div class="mb-4">
                                <label class="form-label"><i class="bi bi-person text-primary"></i> Nama Pemohon</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label"><i class="bi bi-calendar-week text-primary"></i> Hari</label>
                                <input type="text" class="form-control" value="<?= $hari ?>" readonly>
                            </div>

                            <div class="mb-4">
                                <label class="form-label"><i class="bi bi-calendar-date text-primary"></i> Tanggal</label>
                                <input type="date" class="form-control" value="<?= $tanggal ?>" readonly>
                            </div>

                            <div class="mb-5">
                                <label class="form-label"><i class="bi bi-clock text-primary"></i> Jam (24 Jam)</label>
                                <input type="time" class="form-control" name="jam" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" name="simpan" class="btn btn-simpan btn-lg w-100">
                                    <i class="bi bi-check-circle"></i> SIMPAN DATA
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="page-title fs-3 fw-bold mb-0">
                            <i class="bi bi-list-ul"></i> DATA PENDAFTAR
                        </h3>
                        <span class="badge bg-primary fs-6 px-3 py-2"><?= mysqli_num_rows(mysqli_query($conn, "SELECT * FROM daftar")) ?> Total Pendaftar</span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-custom">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No Daftar</th>
                                    <th>Nama Pemohon</th>
                                    <th>Hari</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $data = mysqli_query($conn, "SELECT * FROM daftar ORDER BY id DESC");
                                while ($row = mysqli_fetch_assoc($data)) {
                                ?>
                                <tr>
                                    <td><strong><?= $no++ ?></strong></td>
                                    <td><span class="badge bg-success"><?= $row['no_daftar'] ?></span></td>
                                    <td><?= $row['nama_pemohon'] ?></td>
                                    <td><span class="badge bg-info"><?= $row['hari'] ?></span></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                    <td><strong><?= $row['jam'] ?></strong></td>
                                    <td>
                                        <a href="edit_daftar.php?id=<?= $row['id'] ?>" class="btn btn-edit btn-sm">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="?hapus=<?= $row['id'] ?>" class="btn btn-hapus btn-sm" onclick="return confirm('Hapus data <?= $row['nama_pemohon'] ?>?')">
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
            <div class="text-center mt-5">
                <a href="index.php" class="btn btn-outline-light btn-lg px-4 py-2">
                    <i class="bi bi-arrow-left"></i> KEMBALI
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
