<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Legalitas Perusahaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #0a2647;
            --accent-red: #dc3545;
            --deep-black: #020617;
            --text-dark: #1e293b;
            --text-light: #94a3b8;
            --white: #ffffff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--deep-black);
            color: var(--text-light);
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background-color: rgba(2, 6, 23, 0.95);
            /* Deep black with transparency */
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 0;
        }

        .navbar-brand img {
            height: 50px;
            /* Adjusted size */
        }

        .navbar .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--accent-red) !important;
        }

        /* Toggler Icon color fix for dark mode */
        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(148, 163, 184, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* ===== SECTION ===== */
        .section-legal {
            padding: 100px 0;
            background: radial-gradient(circle at top right, #0d325e 0%, var(--deep-black) 40%);
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-weight: 800;
            color: var(--white);
            margin-bottom: 15px;
            letter-spacing: -0.5px;
        }

        .section-title p {
            color: var(--text-light);
            max-width: 600px;
            margin: auto;
            font-size: 1.1rem;
        }

        /* Separator Line */
        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--accent-red);
            margin: 20px auto 0;
            border-radius: 2px;
        }

        /* ===== CARD LEGAL ===== */
        .legal-card {
            background: rgba(10, 38, 71, 0.4);
            /* Primary blue transparent */
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 40px 30px;
            text-align: center;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        /* Hover Effect */
        .legal-card:hover {
            transform: translateY(-10px);
            background: rgba(10, 38, 71, 0.6);
            border-color: var(--accent-red);
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.15);
            /* Red glow */
        }

        /* Icon Styling */
        .legal-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.03);
            color: var(--accent-red);
            font-size: 36px;
            transition: 0.4s;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .legal-card:hover .legal-icon {
            background: var(--accent-red);
            color: var(--white);
            box-shadow: 0 0 15px var(--accent-red);
        }

        /* Text Styling */
        .legal-card h5 {
            font-weight: 700;
            color: var(--white);
            margin-bottom: 15px;
            font-size: 1.25rem;
        }

        .legal-card p {
            font-size: 0.95rem;
            color: var(--text-light);
            line-height: 1.6;
            margin-bottom: 0;
        }

        /* Link Wrapper */
        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="img/logo/logopt1.png" alt="Logo PT Anugrah Mineral Persada" class="navbar-logo">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navRes">
                <i class="bi bi-list text-white"></i>
            </button>

            <div class="collapse navbar-collapse" id="navRes">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#visi-misi">Visi Misi</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#capability">Kapabilitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#team">Tim</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="section-legal">
        <div class="container">

            <div class="section-title">
                <h2>Legalitas Perusahaan</h2>
                <p>
                    Seluruh dokumen legal perusahaan dikelola secara resmi dan
                    sesuai dengan ketentuan perundang-undangan di sektor
                    pertambangan Indonesia.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <a href="#" class="card-link">
                        <div class="legal-card">
                            <div class="legal-icon">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <h5>Akta Pendirian</h5>
                            <p>
                                Dokumen resmi pendirian perusahaan yang disahkan
                                oleh notaris dan terdaftar secara hukum.
                            </p>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="#" class="card-link">
                        <div class="legal-card">
                            <div class="legal-icon">
                                <i class="bi bi-card-checklist"></i>
                            </div>
                            <h5>NIB Berusaha</h5>
                            <p>
                                Identitas resmi perusahaan yang diterbitkan
                                melalui sistem OSS sebagai legalitas usaha.
                            </p>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="#" class="card-link">
                        <div class="legal-card">
                            <div class="legal-icon">
                                <i class="bi bi-file-earmark-check"></i>
                            </div>
                            <h5>Izin Usaha (IUP)</h5>
                            <p>
                                Perizinan resmi yang memberikan kewenangan
                                perusahaan dalam melakukan kegiatan pertambangan.
                            </p>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="#" class="card-link">
                        <div class="legal-card">
                            <div class="legal-icon">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <h5>NPWP Perusahaan</h5>
                            <p>
                                Nomor Pokok Wajib Pajak sebagai bukti kepatuhan
                                perusahaan terhadap kewajiban perpajakan.
                            </p>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="#" class="card-link">
                        <div class="legal-card">
                            <div class="legal-icon">
                                <i class="bi bi-award"></i>
                            </div>
                            <h5>Sertifikat & Standar</h5>
                            <p>
                                Sertifikasi pendukung yang menunjukkan
                                komitmen perusahaan terhadap mutu dan K3.
                            </p>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="#" class="card-link">
                        <div class="legal-card">
                            <div class="legal-icon">
                                <i class="bi bi-folder2-open"></i>
                            </div>
                            <h5>Dokumen Lainnya</h5>
                            <p>
                                Dokumen legal tambahan yang mendukung operasional
                                dan tata kelola perusahaan.
                            </p>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>