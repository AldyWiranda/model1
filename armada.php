<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heavy Equipment | PT Anugrah Mineral Persada</title>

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
            padding-top: 100px;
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

        /* ===== SECTION HEADER ===== */
        .section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-weight: 800;
            color: var(--white);
            margin-bottom: 15px;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--accent-red);
            margin: 0 auto;
            border-radius: 2px;
        }

        /* ===== FILTER BUTTONS ===== */
        .filter-btn .btn {
            margin: 5px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-light);
        }

        .filter-btn .btn-active {
            background-color: var(--accent-red) !important;
            border-color: var(--accent-red) !important;
            color: var(--white) !important;
        }

        .filter-btn .btn:hover:not(.btn-active) {
            border-color: var(--accent-red);
            color: var(--white);
        }

        /* ===== TABLE STYLING ===== */
        .table-wrap {
            background: rgba(10, 38, 71, 0.2);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(5px);
        }

        .table {
            color: var(--text-light);
            border-color: rgba(255, 255, 255, 0.05);
        }

        .table thead {
            background-color: var(--primary-blue);
            color: var(--white);
        }

        .table thead th {
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .table tbody tr {
            transition: 0.3s;
        }

        .table tbody tr:hover {
            background-color: rgba(220, 53, 69, 0.05);
            color: var(--white);
        }

        .table td {
            padding: 12px 15px;
            vertical-align: middle;
            border-color: rgba(255, 255, 255, 0.05);
        }

        /* ===== GALLERY ===== */
        .gallery-section {
            background: rgba(10, 38, 71, 0.1);
        }

        .gallery-grid img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .gallery-grid img:hover {
            transform: scale(1.05);
            border-color: var(--accent-red);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.5);
        }

        footer {
            background: var(--deep-black);
            color: var(--text-light);
            text-align: center;
            padding: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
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

    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Daftar Heavy Equipment</h2>
                <p>Data inventaris unit alat berat dan pendukung operasional PT. AMP</p>
            </div>

            <div class="text-center filter-btn mb-5">
                <button class="btn btn-active" onclick="filterTable('all', this)">Semua Unit</button>
                <button class="btn" onclick="filterTable('excavator', this)">Excavator</button>
                <button class="btn" onclick="filterTable('dumptruck', this)">Dump Truck</button>
                <button class="btn" onclick="filterTable('dozer', this)">Dozer</button>
                <button class="btn" onclick="filterTable('support', this)">Support Unit</button>
            </div>

            <div class="table-wrap table-responsive shadow-lg">
                <table class="table table-hover align-middle" id="unitTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jumlah</th>
                            <th>Unit / Type</th>
                            <th>No. Unit</th>
                            <th>S/N Engine</th>
                            <th>S/N Chasis</th>
                            <th>Tahun</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr data-category="excavator">
                            <td>1</td>
                            <td>1</td>
                            <td>EXCAVATOR HITACHI ZX 330</td>
                            <td>EC-054</td>
                            <td>SS7224</td>
                            <td>AUP-040296</td>
                            <td>2011</td>
                        </tr>
                        <tr data-category="excavator">
                            <td>2</td>
                            <td>1</td>
                            <td>EXCAVATOR KOBELCO SK 330</td>
                            <td>EC-096</td>
                            <td>-</td>
                            <td>LC14-T1232</td>
                            <td>2018</td>
                        </tr>
                        <tr data-category="excavator">
                            <td>3</td>
                            <td>1</td>
                            <td>EXCAVATOR VOLVO EC 950E</td>
                            <td>EC-090</td>
                            <td>D16F*109598*A</td>
                            <td>VCEC950EVO00370043</td>
                            <td>2018</td>
                        </tr>
                        <tr data-category="dumptruck">
                            <td>6</td>
                            <td>1</td>
                            <td>OHT CATERPILLAR 773</td>
                            <td>HD-013</td>
                            <td>KPH00703</td>
                            <td>CAT0773ECASK00647*</td>
                            <td>2017</td>
                        </tr>
                        <tr data-category="dumptruck">
                            <td>9</td>
                            <td>1</td>
                            <td>VOLVO ARTHICULATED A40G</td>
                            <td>DT-252</td>
                            <td>D1EF*724669*A</td>
                            <td>VCE0A40GA00322324</td>
                            <td>2017</td>
                        </tr>
                        <tr data-category="dozer">
                            <td>13</td>
                            <td>1</td>
                            <td>DOZER CATERPILLAR D9R</td>
                            <td>TR-127</td>
                            <td>48W49736</td>
                            <td>*WDM4406*</td>
                            <td>2017</td>
                        </tr>
                        <tr data-category="support">
                            <td>24</td>
                            <td>1</td>
                            <td>TOWER LAMP JCB 6,4 KW</td>
                            <td>TL-01</td>
                            <td>A7606</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="section gallery-section">
        <div class="container">
            <div class="section-title">
                <h2>Galeri Heavy Equipment</h2>
            </div>
            <div class="row g-4 gallery-grid">
                <div class="col-6 col-md-3"><img src="bg/he1.jpg" alt="HE 1"></div>
                <div class="col-6 col-md-3"><img src="bg/he2.jpg" alt="HE 2"></div>
                <div class="col-6 col-md-3"><img src="bg/he3.jpg" alt="HE 3"></div>
                <div class="col-6 col-md-3"><img src="bg/he4.jpg" alt="HE 4"></div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p class="mb-0">© 2026 PT Anugrah Mineral Persada. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        function filterTable(category, btn) {
            // Update active button style
            const buttons = document.querySelectorAll('.filter-btn .btn');
            buttons.forEach(b => b.classList.remove('btn-active'));
            btn.classList.add('btn-active');

            // Filter rows
            const rows = document.querySelectorAll('#unitTable tbody tr');
            rows.forEach(row => {
                if (category === 'all' || row.dataset.category === category) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>