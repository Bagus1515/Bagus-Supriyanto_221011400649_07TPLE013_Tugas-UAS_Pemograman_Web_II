<?php
include 'koneksi.php';

// Ambil data berdasarkan id secara aman
$id = $_GET['id'] ?? '';

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM daftar WHERE id = ?");
    $stmt->bind_param("i", $id); // "i" = integer
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    $stmt->close();
} else {
    die("ID tidak ditemukan.");
}

// Proses update
if (isset($_POST['update'])) {
    $nama = $_POST['nama'] ?? '';
    $jam = $_POST['jam'] ?? '';

    // Prepared statement untuk update
    $stmt = $conn->prepare("UPDATE daftar SET nama_pemohon = ?, jam = ? WHERE id = ?");
    $stmt->bind_param("ssi", $nama, $jam, $id); // "ssi" = string, string, integer
    $stmt->execute();
    $stmt->close();

    header("Location: daftar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pendaftar - Kantor Imigrasi</title>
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
        .form-control, .form-control[readonly] {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            margin-bottom: 1.5rem;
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
        .btn-update {
            background: linear-gradient(135deg, var(--success-green), #059669);
            border: none;
            border-radius: 16px;
            padding: 1.25rem 3rem;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
            width: 100%;
        }
        .btn-update:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.4);
        }
        .btn-back {
            background: linear-gradient(135deg, var(--accent-gold), #d97706);
            border: none;
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            color: white;
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3);
        }
        .page-title {
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .info-header {
            background: linear-gradient(135deg, var(--secondary-blue), var(--primary-navy));
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2.5rem;
            color: white;
            text-align: center;
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.3);
        }
        .info-number {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
            margin-bottom: 0.5rem;
        }
        @media (max-width: 768px) {
            .edit-card {
                margin-top: 80px;
                margin: 20px;
                border-radius: 20px;
            }
            .info-number { font-size: 2rem; }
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
                <a class="nav-link text-white" href="daftar.php">← Data Pendaftar</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    <!-- Info Header -->
                    <div class="info-header">
                        <span class="info-number"><?= htmlspecialchars($data['no_daftar']) ?></span>
                        <h1 class="fs-2 fw-bold mb-2">Edit Pendaftaran</h1>
                        <p class="mb-0 opacity-90"><?= htmlspecialchars($data['nama_pemohon']) ?></p>
                    </div>

                    <!-- Edit Form -->
                    <div class="edit-card p-4 p-lg-5">
                        <h2 class="page-title fs-2 fw-bold text-center mb-5">
                            <i class="bi bi-pencil-square"></i> UPDATE DATA PENDAFTAR
                        </h2>

                        <form method="post">
                            <!-- Readonly Fields (Top Section) -->
                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <label class="form-label fs-5">
                                        <i class="bi bi-hash text-primary"></i> No Daftar
                                    </label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['no_daftar']) ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-5">
                                        <i class="bi bi-calendar-week text-primary"></i> Hari
                                    </label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($data['hari']) ?>" readonly>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fs-5">
                                        <i class="bi bi-calendar-date text-primary"></i> Tanggal
                                    </label>
                                    <input type="date" class="form-control" value="<?= htmlspecialchars($data['tanggal']) ?>" readonly>
                                </div>
                            </div>

                            <!-- Editable Fields (Bottom Section) -->
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fs-5">
                                        <i class="bi bi-person-fill text-primary"></i> Nama Pemohon <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" name="nama" 
                                           value="<?= htmlspecialchars($data['nama_pemohon']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fs-5">
                                        <i class="bi bi-clock text-primary"></i> Jam (24 Jam) <span class="text-danger">*</span>
                                    </label>
                                    <input type="time" class="form-control" name="jam" 
                                           value="<?= htmlspecialchars($data['jam']) ?>" required>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mt-5 g-3">
                                <div class="col-md-6">
                                    <button type="submit" name="update" class="btn btn-update btn-lg">
                                        <i class="bi bi-check2-square"></i> UPDATE DATA
                                    </button>
                                </div>
                                <div class="col-md-6">
                                    <a href="daftar.php" class="btn btn-back btn-lg">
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
</body>
</html>
