<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>PT Anugrah Mineral Persada | Mining Contractor</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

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
            background-color: var(--white);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }

        /* --- Navbar --- */
        .navbar {
            padding: 20px 0;
            transition: all 0.4s;
            background: black;
        }

        /* Pengaturan ukuran logo */
        .navbar-logo {
            height: 50px;
            /* Atur tinggi logo sesuai keinginan Anda */
            width: auto;
            /* Biarkan lebar otomatis agar tidak gepeng */
            transition: all 0.4s;
        }

        /* Opsional: Mengecilkan logo sedikit saat halaman di-scroll */
        .navbar.scrolled .navbar-logo {
            height: 40px;
        }

        /* Memastikan area brand tidak memiliki padding berlebih */
        .navbar-brand {
            padding: 0;
            display: flex;
            align-items: center;
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: var(--deep-black);
                margin-top: 15px;
                padding: 20px;
                border-radius: 4px;
            }
        }

        .nav-link {
            color: var(--white) !important;
            font-size: 0.85rem;
            text-transform: uppercase;
            font-weight: 600;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: var(--accent-red) !important;
        }

        .brand-mineral {
            color: var(--accent-red);
        }

        /* --- Hero --- */
        .hero {
            min-height: 100vh;
            background: linear-gradient(rgba(2, 6, 23, 0.7), rgba(2, 6, 23, 0.7)),
                url('https://images.unsplash.com/photo-1516937941344-00b4e0337589?q=80&w=2070');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: var(--white);
            padding-top: 80px;
        }

        /* --- Sections --- */
        .section-dark {
            background-color: var(--deep-black);
            color: var(--white);
            padding: 100px 0;
        }

        .section-light {
            padding: 100px 0;
            background-color: #fff;
        }

        .title-line {
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }

        .title-line::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 4px;
            background: var(--accent-red);
        }

        .img-profile-wrapper {
            display: inline-block;
            border-radius: 10px;
            overflow: hidden;
            background-color: transparent;
            /* Ubah ke #f8f9fa jika ingin ada background abu tipis */
        }

        /* --- Cards --- */
        .card-square {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            height: 100%;
            text-decoration: none;
            display: block;
            transition: 0.3s;
            color: inherit;
        }

        .card-square:hover {
            border-color: var(--accent-red);
            background: rgba(220, 53, 69, 0.05);
            transform: translateY(-5px);
            color: inherit;
        }

        /* --- Team --- */
        .team-box {
            background: rgba(255, 255, 255, 0.03);
            padding: 20px;
            border-radius: 15px;
            transition: 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .team-img-wrapper {
            width: 100%;
            /* Menjaga rasio foto tetap 1:1 (persegi) atau 3:4 (persegi panjang) */
            aspect-ratio: 1 / 1;
            overflow: hidden;
            border-radius: 12px;
            margin-bottom: 15px;
            background-color: var(--primary-blue);
            /* Warna cadangan jika gambar loading */
        }

        .team-img-wrapper img {
            width: 100%;
            height: 100%;
            /* KUNCI UTAMA: Gambar akan mengisi ruang secara proporsional */
            object-fit: cover;
            /* Mengarahkan fokus potongan ke bagian atas (wajah) */
            object-position: top center;
            transition: transform 0.5s ease;
        }

        .team-box:hover img {
            transform: scale(1.05);
            /* Efek zoom halus saat di-hover */
        }

        /* --- Floating WhatsApp --- */
        .fab-wa {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25D366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            z-index: 999;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
        }

        .fab-wa:hover {
            transform: scale(1.1);
            color: white;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .contact-img-wrapper {
            padding: 10px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 15px;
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
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#visi-misi">Visi Misi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#capability">Kapabilitas</a></li>
                    <li class="nav-item"><a class="nav-link" href="#team">Tim</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8" data-aos="fade-up">
                    <h1 class="display-3 fw-bold mb-4">
                        PT ANUGRAH <br><span class="brand-mineral">MINERAL</span> PERSADA
                    </h1>
                    <p class="lead mb-5 opacity-75">Mitra strategis dalam industri pertambangan batubara dengan standar operasional kelas dunia dan mengutamakan keselamatan kerja.</p>
                    <div class="d-flex gap-3">
                        <a href="#contact" class="btn btn-danger btn-lg rounded-0 px-4">HUBUNGI KAMI</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-5 section-light">
        <div class="container">
            <div class="row align-items-center g-5 mb-5 text-center text-lg-start">
                <div class="col-lg-12">
                    <h2 class="title-line mb-4 d-inline-block">Tentang Kami</h2>
                    <h3 class="h4 mb-4 text-primary fw-bold">Partner Terpercaya dalam Pengelolaan Tambang</h3>
                    <p class="text-justify lead">PT. Anugrah Mineral Persada (AMP Mining Contractor), hadir sebagai perusahaan yang bergerak di bidang pertambangan dengan komitmen tinggi terhadap profesionalisme, kualitas, dan kinerja berkelanjutan, sehingga mampu bersaing dan menjadi mitra yang andal bagi mitra bisnis maupun calon mitra bisnis. Kami menyambut baik terjalinnya kerja sama dan berharap kemitraan ini dapat membawa kesuksesan serta kemajuan bersama.</p>
                    <p class="text-justify lead">Kami memiliki komitmen kuat untuk menjadi perusahaan nasional yang unggul dalam operasional dan memberikan kontribusi nyata bagi energi Indonesia.</p>
                </div>
            </div>

            <div class="row justify-content-center" data-aos="fade-up">
                <div class="col-lg-12">
                    <div class="p-4 p-md-5 border-start border-danger border-5 shadow bg-white rounded-3">
                        <div class="mb-5">
                            <h3 class="title-line mb-0 fs-4">Prioritas Kami</h3>
                        </div>
                        <div class="row g-4 align-items-stretch">
                            <div class="col-md-4">
                                <div class="d-flex h-100 align-items-start">
                                    <div class="flex-shrink-0 text-danger bg-danger-subtle p-3 rounded-circle me-3">
                                        <i class="bi bi-shield-check fs-3"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-2">Keamanan & K3</h5>
                                        <p class="small text-muted mb-0">Menjamin keselamatan kerja sebagai prioritas utama di setiap operasi.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex h-100 align-items-start">
                                    <div class="flex-shrink-0 text-danger bg-danger-subtle p-3 rounded-circle me-3">
                                        <i class="bi bi-gear-wide-connected fs-3"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-2">Efisiensi Tinggi</h5>
                                        <p class="small text-muted mb-0">Mengoptimalkan sumber daya untuk hasil produksi yang maksimal.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex h-100 align-items-start">
                                    <div class="flex-shrink-0 text-danger bg-danger-subtle p-3 rounded-circle me-3">
                                        <i class="bi bi-people fs-3"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-2">Integritas</h5>
                                        <p class="small text-muted mb-0">Membangun hubungan transparan dengan seluruh mitra bisnis.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="visi-misi" class="section-light bg-white pt-0">
        <div class="container">
            <div class="row justify-content-center mb-5" data-aos="fade-up">
                <div class="col-lg-10">
                    <div class="p-4 p-md-5 text-white shadow-lg text-center" style="background-color: #0a2647; border-radius: 4px;">
                        <h2 class="text-white mb-4" style="letter-spacing: 2px; font-weight: 800;">VISI KAMI</h2>
                        <p class="lead mb-0 px-md-5 fst-italic">
                            " Menjadi perusahaan pertambangan batubara yang profesional, berdaya saing, dan berwawasan lingkungan di Indonesia, serta berkomitmen dalam menjamin kesejahteraan sosial dan ekonomi bagi pemegang saham, karyawan, dan masyarakat sekitar, sekaligus berperan aktif dalam mendukung pembangunan daerah melalui program tanggung jawab sosial perusahaan (CSR) yang terencana dan tepat sasaran."
                        </p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center" data-aos="fade-up">
                <div class="col-lg-10">
                    <div class="text-center mb-4">
                        <h2 class="title-line">Misi Kami</h2>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <div class="p-3 border h-100 shadow-sm bg-white border-top-0 border-end-0 border-bottom-0 border-start border-danger border-3">
                                <span class="text-danger fw-bold fs-5">01</span>
                                <p class="mt-2 mb-0 small">Menjamin kepastian produksi, pengadaan, dan pengiriman batubara secara tepat waktu dan berkelanjutan.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="p-3 border h-100 shadow-sm bg-white border-top-0 border-end-0 border-bottom-0 border-start border-danger border-3">
                                <span class="text-danger fw-bold fs-5">02</span>
                                <p class="mt-2 mb-0 small">Meningkatkan kompetensi, etos kerja, dan profesionalisme karyawan guna memberikan layanan berkualitas kepada pelanggan dan mitra usaha.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="p-3 border h-100 shadow-sm bg-white border-top-0 border-end-0 border-bottom-0 border-start border-danger border-3">
                                <span class="text-danger fw-bold fs-5">03</span>
                                <p class="mt-2 mb-0 small">Mewujudkan perusahaan yang sehat dan menguntungkan secara finansial dengan didukung manajemen yang solid dan profesional.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="p-3 border h-100 shadow-sm bg-white border-top-0 border-end-0 border-bottom-0 border-start border-danger border-3">
                                <span class="text-danger fw-bold fs-5">04</span>
                                <p class="mt-2 mb-0 small">Menyediakan sistem logistik yang andal serta memberikan respons dan solusi yang cepat dan tepat bagi pelanggan dan mitra bisnis.</p>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <div class="p-3 border h-100 shadow-sm bg-white border-top-0 border-end-0 border-bottom-0 border-start border-danger border-3">
                                <span class="text-danger fw-bold fs-5">05</span>
                                <p class="mt-2 mb-0 small">Menjadikan peningkatan kesejahteraan karyawan sebagai salah satu prioritas utama perusahaan.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="capability" class="section-dark">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="title-line">Kapabilitas Kami</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="berkas.php" class="text-decoration-none text-reset">
                        <div class="card-square">
                            <i class="bi bi-shield-check fs-1 text-danger mb-3"></i>
                            <h4 class="text-white">Legalitas & Kepatuhan</h4>
                            <p class="small text-light">Dokumen perizinan dan kelengkapan administrasi PT. AMP sesuai ketentuan yang berlaku.</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="armada.php" class="text-decoration-none text-reset">
                        <div class="card-square">
                            <i class="bi bi-truck fs-1 text-danger mb-3"></i>
                            <h4>Armada Alat Berat</h4>
                            <p class="small text-light">Dukungan ketersediaan unit Excavator dan Articulated Dump Truck (ADT) oleh PT. AMP untuk menunjang operasional di lapangan.</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4">
                    <a href="galeri.php" class="text-decoration-none text-reset">
                        <div class="card-square">
                            <i class="bi bi-image fs-1 text-danger mb-3"></i>
                            <h4>Galeri kegiatan kami</h4>
                            <p class="small text-light">Dokumentasi aktivitas operasional PT. AMP sebagai bukti pelaksanaan kegiatan.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="team" class="section-light py-5">
        <div class="container text-center">
            <h2 class="title-line mb-5">Struktur Manajemen</h2>
            <div class="row justify-content-center g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="team-box" data-aos="fade-up">
                        <div class="team-img-wrapper">
                            <img src="img/person/pyudi.jpg" class="img-fluid" alt="FERDY WAHYU YUDIANTO">
                        </div>
                        <h5 class="fw-bold mb-1 text-dark">FERDY WAHYU YUDIANTO</h5>
                        <p class="text-danger small fw-bold mb-0">Direktur Utama</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="team-box" data-aos="fade-up" data-aos-delay="100">
                        <div class="team-img-wrapper">
                            <img src="img/person/pfal.jpg" class="img-fluid" alt="FALDY WAHYU D. DIASTO">
                        </div>
                        <h5 class="fw-bold mb-1 text-dark">FALDY WAHYU D. DIASTO</h5>
                        <p class="text-danger small fw-bold mb-0">Komisaris</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section id="contact" class="section-dark py-5">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-6 col-md-8" data-aos="fade-left">
                    <div class="text-start">
                        <h2 class="title-line mb-4 text-white">Kontak Kami</h2>
                        <p class="text-light opacity-75 mb-5">Silakan hubungi kami untuk informasi lebih lanjut mengenai layanan kontraktor pertambangan dan kerja sama strategis.</p>

                        <div class="contact-info">
                            <div class="d-flex align-items-start mb-4">
                                <div class="icon-box me-3 flex-shrink-0 text-danger bg-white bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-geo-alt fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-white fw-bold mb-1">Alamat Kantor</p>
                                    <p class="text-light small mb-0 opacity-75">
                                        Jl. Tantina II No. 29 Kelurahan Bandara, Kecamatan Sungai Pinang Kota Samarinda, Kalimantan Timur 75242
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-box me-3 flex-shrink-0 text-danger bg-white bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-whatsapp fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-white fw-bold mb-1">WhatsApp</p>
                                    <a href="https://wa.me/628123456789" target="_blank" class="text-light small text-decoration-none hover-text-danger">
                                        +62 812 3456 789
                                    </a>
                                </div>
                            </div>

                            <div class="d-flex align-items-center">
                                <div class="icon-box me-3 flex-shrink-0 text-danger bg-white bg-opacity-10 p-3 rounded-circle">
                                    <i class="bi bi-envelope fs-4"></i>
                                </div>
                                <div>
                                    <p class="text-white fw-bold mb-1">Email Resmi</p>
                                    <a href="mailto:amp.mining12@gmail.com" class="text-light small text-decoration-none hover-text-danger">
                                        amp.mining12@gmail.com
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <footer class="bg-black py-4 text-center">
        <div class="container">
            <p class="small text-light mb-0">&copy; 2025 <span class="fw-bold">PT ANUGRAH <span class="text-danger">MINERAL</span> PERSADA</span>. All Rights Reserved.</p>
        </div>
    </footer>

    <a href="https://wa.me/628xxxxx" class="fab-wa" target="_blank">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        window.onscroll = function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        };
    </script>
</body>

</html>