<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: daftar_ulang.php");
    exit;
}

// Ambil data yang akan diedit
$q = mysqli_query($conn, "SELECT * FROM daftar_ulang WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

// Fungsi nomor antrian
function getNextAntrian($tanggal) {
    global $conn;
    $q = mysqli_query($conn, "SELECT MAX(no_antrian) AS max FROM daftar_ulang WHERE tanggal='$tanggal'");
    $d = mysqli_fetch_assoc($q);
    return $d['max'] + 1;
}

if (isset($_POST['update'])) {
    $keperluan = $_POST['keperluan'];
    $ktp = $_POST['ktp'];
    $kk = $_POST['kk'];
    $ijazah = $_POST['ijazah'];

    // Logika Keterangan & No Antrian
    if ($ktp=='Ada' && $kk=='Ada' && $ijazah=='Ada') {
        $keterangan = 'OK';
        $no_antrian = getNextAntrian($data['tanggal']);
    } else {
        $keterangan = 'Tidak';
        $no_antrian = 0;
    }

    // Update data
    mysqli_query($conn, "UPDATE daftar_ulang SET 
        keperluan='$keperluan',
        ktp='$ktp',
        kk='$kk',
        ijazah='$ijazah',
        keterangan='$keterangan',
        no_antrian='$no_antrian'
        WHERE id='$id'
    ");

    header("Location: daftar_ulang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Daftar Ulang - Kantor Imigrasi</title>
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
        .edit-card {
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
        .form-control, .form-control[readonly], .form-select {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            margin-bottom: 1.5rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
        }
        .form-control[readonly] {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: var(--primary-navy);
            font-weight: 600;
        }
        .status-preview {
            background: linear-gradient(135deg, var(--success-green), #059669);
            border-radius: 16px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: center;
            color: white;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        }
        .status-preview.danger {
            background: linear-gradient(135deg, var(--danger-red), #dc2626);
            box-shadow: 0 10px 30px rgba(239, 68, 68, 0.3);
        }
        .btn-update {
            background: linear-gradient(135deg, var(--secondary-blue), var(--primary-navy));
            border: none;
            border-radius: 16px;
            padding: 1rem 3rem;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
            width: 100%;
        }
        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.4);
        }
        .btn-back {
            background: linear-gradient(135deg, var(--accent-gold), #d97706);
            border: none;
            border-radius: 12px;
            padding: 0.875rem 2rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        }
        .page-title {
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .info-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .info-success { background: rgba(16, 185, 129, 0.1); color: var(--success-green); border: 1px solid rgba(16, 185, 129, 0.2); }
        .info-danger { background: rgba(239, 68, 68, 0.1); color: var(--danger-red); border: 1px solid rgba(239, 68, 68, 0.2); }
        @media (max-width: 768px) {
            .edit-card {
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
                <a class="nav-link text-white" href="daftar_ulang.php">← Daftar Ulang</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <div class="edit-card p-4 p-lg-5">
                        <!-- Header -->
                        <div class="text-center mb-5">
                            <h1 class="page-title fs-1 fw-bold mb-3">
                                <i class="bi bi-pencil-square"></i> EDIT DAFTAR ULANG
                            </h1>
                            <div class="info-badge info-success">
                                <i class="bi bi-info-circle"></i>
                                No Daftar: <strong><?= $data['no_daftar'] ?></strong>
                            </div>
                        </div>

                        <!-- Data Readonly -->
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fs-5">
                                    <i class="bi bi-person text-primary"></i> Nama Pemohon
                                </label>
                                <input type="text" class="form-control" value="<?= $data['nama_pemohon'] ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-5">
                                    <i class="bi bi-calendar-week text-primary"></i> Hari & Tanggal
                                </label>
                                <input type="text" class="form-control" value="<?= $data['hari'] . ', ' . date('d/m/Y', strtotime($data['tanggal'])) ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-5">
                                    <i class="bi bi-clock text-primary"></i> Jam
                                </label>
                                <input type="time" class="form-control" value="<?= $data['jam'] ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fs-5">
                                    <i class="bi bi-hash text-primary"></i> No Daftar
                                </label>
                                <input type="text" class="form-control" value="<?= $data['no_daftar'] ?>" readonly>
                            </div>
                        </div>

                        <!-- Form Edit -->
                        <form method="post">
                            <h4 class="page-title fs-3 fw-bold mb-4">
                                <i class="bi bi-gear-fill"></i> Update Dokumen
                            </h4>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">
                                        <i class="bi bi-briefcase text-primary"></i> Keperluan
                                    </label>
                                    <select name="keperluan" class="form-select" required>
                                        <option value="Wisata" <?= $data['keperluan']=='Wisata'?'selected':'' ?>>🗺️ Wisata</option>
                                        <option value="Bekerja" <?= $data['keperluan']=='Bekerja'?'selected':'' ?>>💼 Bekerja</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="bi bi-card-text text-primary"></i> KTP
                                    </label>
                                    <select name="ktp" class="form-select" required>
                                        <option value="Ada" <?= $data['ktp']=='Ada'?'selected':'' ?>>✅ Ada</option>
                                        <option value="Tidak" <?= $data['ktp']=='Tidak'?'selected':'' ?>>❌ Tidak</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="bi bi-people text-primary"></i> KK
                                    </label>
                                    <select name="kk" class="form-select" required>
                                        <option value="Ada" <?= $data['kk']=='Ada'?'selected':'' ?>>✅ Ada</option>
                                        <option value="Tidak" <?= $data['kk']=='Tidak'?'selected':'' ?>>❌ Tidak</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">
                                        <i class="bi bi-book text-primary"></i> Ijazah/Akta
                                    </label>
                                    <select name="ijazah" class="form-select" required>
                                        <option value="Ada" <?= $data['ijazah']=='Ada'?'selected':'' ?>>✅ Ada</option>
                                        <option value="Tidak" <?= $data['ijazah']=='Tidak'?'selected':'' ?>>❌ Tidak</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Status Preview -->
                            <div id="statusPreview" class="status-preview <?= ($data['ktp']=='Ada' && $data['kk']=='Ada' && $data['ijazah']=='Ada') ? '' : 'danger' ?>">
                                <i class="bi bi-check-circle-fill fs-1 mb-3 d-block <?= ($data['ktp']=='Ada' && $data['kk']=='Ada' && $data['ijazah']=='Ada') ? '' : 'bi-x-circle-fill' ?>"></i>
                                <h3 id="statusText"><?= ($data['ktp']=='Ada' && $data['kk']=='Ada' && $data['ijazah']=='Ada') ? '✅ BERKAS LENGKAP' : '❌ BERKAS BELUM LENGKAP' ?></h3>
                                <p id="antrianText">
                                    <?php if($data['keterangan']=='OK'): ?>
                                        No Antrian: <strong><?= $data['no_antrian'] ?></strong>
                                    <?php else: ?>
                                        Lengkapi semua dokumen untuk mendapatkan nomor antrian
                                    <?php endif; ?>
                                </p>
                            </div>

                            <!-- Buttons -->
                            <div class="row mt-5 g-3">
                                <div class="col-md-6">
                                    <button type="submit" name="update" class="btn btn-update btn-lg">
                                        <i class="bi bi-check2-square"></i> UPDATE DATA
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="daftar_ulang.php" class="btn btn-back btn-lg">
                                        <i class="bi bi-arrow-left"></i> KEMBALI
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Real-time status preview
        document.querySelectorAll('select[name="ktp"], select[name="kk"], select[name="ijazah"]').forEach(select => {
            select.addEventListener('change', updateStatusPreview);
        });

        function updateStatusPreview() {
            const ktp = document.querySelector('select[name="ktp"]').value;
            const kk = document.querySelector('select[name="kk"]').value;
            const ijazah = document.querySelector('select[name="ijazah"]').value;
            const preview = document.getElementById('statusPreview');
            const statusText = document.getElementById('statusText');
            const antrianText = document.getElementById('antrianText');
            const icon = preview.querySelector('i.bi');

            if (ktp === 'Ada' && kk === 'Ada' && ijazah === 'Ada') {
                preview.classList.remove('danger');
                preview.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                statusText.innerHTML = '✅ BERKAS LENGKAP';
                icon.className = 'bi bi-check-circle-fill fs-1 mb-3 d-block';
                antrianText.innerHTML = 'Semua dokumen lengkap! Siap mendapatkan nomor antrian.';
            } else {
                preview.classList.add('danger');
                preview.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
                statusText.innerHTML = '❌ BERKAS BELUM LENGKAP';
                icon.className = 'bi bi-x-circle-fill fs-1 mb-3 d-block';
                antrianText.innerHTML = 'Lengkapi semua dokumen untuk mendapatkan nomor antrian';
            }
        }
    </script>
</body>
</html>
