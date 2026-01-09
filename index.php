<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Paspor - Kantor Imigrasi Cabang</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-navy: #1e3a8a;
            --secondary-blue: #3b82f6;
            --accent-gold: #f59e0b;
            --glass-bg: rgba(255, 255, 255, 0.25);
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        .hero-section {
            padding: 100px 0;
            text-align: center;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-navy), var(--secondary-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }
        .hero-subtitle {
            font-size: 1.5rem;
            color: #cbd5e1;
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease 0.2s both;
        }
        .programmer-credit {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 1.5rem 2rem;
            color: #e2e8f0;
            font-size: 0.95rem;
            font-weight: 500;
            max-width: 600px;
            margin: 2rem auto 3rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 1s ease 0.4s both;
        }
        .programmer-credit .highlight {
            color: var(--accent-gold);
            font-weight: 700;
        }
        .navbar-custom {
            backdrop-filter: blur(20px);
            background: var(--glass-bg);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow);
            padding: 1rem 0;
        }
        .nav-link-custom {
            color: #f8fafc !important;
            font-weight: 500;
            padding: 0.75rem 1.5rem !important;
            border-radius: 50px;
            transition: all 0.3s ease;
            margin: 0 0.5rem;
        }
        .nav-link-custom:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .nav-link-custom.active {
            background: var(--secondary-blue);
            color: white !important;
        }
        .nav-link-custom i {
            margin-right: 0.5rem;
        }
        .navbar-toggler-custom {
            border: none;
            padding: 0.5rem;
        }
        .navbar-toggler-custom:focus {
            box-shadow: none;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            .hero-subtitle {
                font-size: 1.2rem;
            }
            .programmer-credit {
                margin: 1.5rem 1rem 2rem;
                padding: 1.25rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-white fs-3" href="#">
                <i class="bi bi-passport-fill text-warning"></i> IMIGrasi
            </a>
            <button class="navbar-toggler navbar-toggler-custom" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-white fs-3"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="daftar.php">
                            <i class="bi bi-person-plus"></i> DAFTAR
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="daftar_ulang.php">
                            <i class="bi bi-arrow-repeat"></i> DAFTAR ULANG
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="pengurusan.php">
                            <i class="bi bi-gear-fill"></i> PENGURUSAN
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">PENGAJUAN PASPOR</h1>
            <p class="hero-subtitle">Kantor Imigrasi Cabang</p>
            
            <!-- Programmer Credit -->
            <div class="programmer-credit">
                <i class="bi bi-laptop-fill me-2"></i>
                <strong>Programmer:</strong> 
                <span class="highlight">Bagus Supriyanto</span><br>
                <small>221011400649 | 07TPLE13 | UAS Pemrograman Web II</small>
            </div>
            
            <hr class="w-50 mx-auto border-warning border-3 opacity-75">
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
