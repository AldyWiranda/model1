<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Galeri Kegiatan - PT AMP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background-color: rgba(2, 6, 23, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding: 15px 0;
        }

        .navbar-brand img {
            height: 50px;
        }

        .navbar .nav-link {
            color: var(--text-light) !important;
            font-weight: 500;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--accent-red) !important;
        }

        /* ===== HEADER SECTION ===== */
        .gallery-header {
            padding: 120px 0 60px;
            background: radial-gradient(circle at top right, #0d325e 0%, var(--deep-black) 50%);
            text-align: center;
        }

        .gallery-header h1 {
            font-weight: 800;
            color: var(--white);
            margin-bottom: 15px;
        }

        .header-line {
            width: 60px;
            height: 4px;
            background: var(--accent-red);
            margin: 0 auto;
            border-radius: 2px;
        }

        /* ===== GALLERY CARD ===== */
        .gallery-item {
            position: relative;
            background: rgba(10, 38, 71, 0.3);
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            /* Transition dihapus karena tidak ada lagi perubahan state hover */
        }

        /* Efek hover gallery-item:hover (Transform & Shadow) DIHAPUS */

        /* Image Wrapper */
        .gallery-img-container {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .gallery-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Efek Zoom gallery-item:hover img DIHAPUS */

        /* Overlay DIHAPUS (Display none agar tidak menghalangi gambar) */
        .gallery-overlay {
            display: none;
        }

        /* Caption Styling */
        .gallery-caption {
            padding: 20px;
        }

        .gallery-caption h5 {
            color: var(--white);
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 1.1rem;
        }

        .gallery-caption p {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 0;
        }

        /* Custom Back Button */
        .btn-back {
            background: transparent;
            border: 1px solid var(--accent-red);
            color: var(--white);
            padding: 8px 20px;
            border-radius: 5px;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
            margin-bottom: 40px;
        }

        .btn-back:hover {
            background: var(--accent-red);
            color: var(--white);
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

    <header class="gallery-header">
        <div class="container">
            <h1>Galeri Kegiatan</h1>
            <p>Dokumentasi operasional dan aktivitas lapangan PT. Anugrah Mineral Persada</p>
            <div class="header-line"></div>
        </div>
    </header>

    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="gallery-item">
                        <div class="gallery-img-container">
                            <img src="img/galeri/k1.jpg" alt="Aktivitas Tambang">
                        </div>
                        <div class="gallery-caption">
                            <h5>Operasi Produksi</h5>
                            <p>Lokasi Site Kalimantan Timur</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="gallery-item">
                        <div class="gallery-img-container">
                            <img src="img/galeri/k2.jpg" alt="Safety Briefing">
                        </div>
                        <div class="gallery-caption">
                            <h5>Safety Briefing</h5>
                            <p>Komitmen K3LH sebelum memulai kerja</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="gallery-item">
                        <div class="gallery-img-container">
                            <img src="img/galeri/k3.jpg" alt="Loading Batubara">
                        </div>
                        <div class="gallery-caption">
                            <h5>Loading Batubara</h5>
                            <p>Proses pemuatan menuju Jetty</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="gallery-item">
                        <div class="gallery-img-container">
                            <img src="img/galeri/k3.jpg" alt="Loading Batubara">
                        </div>
                        <div class="gallery-caption">
                            <h5>Loading Batubara</h5>
                            <p>Proses pemuatan menuju Jetty</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="gallery-item">
                        <div class="gallery-img-container">
                            <img src="img/galeri/k3.jpg" alt="Loading Batubara">
                        </div>
                        <div class="gallery-caption">
                            <h5>Loading Batubara</h5>
                            <p>Proses pemuatan menuju Jetty</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 text-center border-top border-secondary mt-5">
        <p class="small mb-0">&copy; 2024 PT. Anugrah Mineral Persada. All Rights Reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>