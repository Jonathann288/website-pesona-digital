<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portal Pemerintah Provinsi Papua Selatan</title>
    <link rel="stylesheet" href="assets/css/style.css" />
</head>
<style>
    :root {
        --brand: #0a9396;
        --brand-dark: #005f73;
        --accent: #94d2bd;
        --ink: #0b0e11;
        --muted: #6b7280;
        --bg: #f8fafc
    }

    * {
        box-sizing: border-box
    }

    body {
        margin: 0;
        font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
        color: var(--ink);
        background: var(--bg)
    }

    .container {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 16px
    }

    main {
        padding: 16px 0 48px
    }

    /* Hero */
    .hero {
        position: relative;
        margin: 16px 0
    }

    .hero-media {
        position: relative;
        height: 64vh;
        min-height: 420px;
        border-radius: 18px;
        overflow: hidden
    }

    .hero-media img,
    .hero-media video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0, 0, 0, .35), rgba(0, 0, 0, .45));
        display: flex;
        align-items: center
    }

    .hero-content {
        padding: 2rem 3rem;
        color: #fff;
        max-width: 980px
    }

    .hero h1 {
        font-weight: 800;
        font-size: clamp(28px, 4vw, 44px);
        margin: 0 0 .25rem
    }

    .hero p {
        margin: 0 0 1rem;
        opacity: .95
    }

    .btn {
        display: inline-block;
        padding: .8rem 1rem;
        border-radius: 12px;
        background: #e0523d;
        color: #fff;
        text-decoration: none;
        font-weight: 700
    }

    .btn-outline {
        background: #ffffff14;
        border: 1px solid #ffffff55
    }

    /* Quick stats */
    .quick-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin: 24px 0
    }

    .stat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 16px;
        display: flex;
        gap: 12px;
        align-items: center;
        box-shadow: 0 6px 18px -12px rgba(2, 6, 23, .15)
    }

    .stat .ico {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: var(--accent);
        display: grid;
        place-items: center;
        font-weight: 700;
        color: var(--brand-dark)
    }

    .stat h3 {
        margin: 0;
        font-size: 14px;
        color: var(--muted);
        font-weight: 700;
        letter-spacing: .2px
    }

    .stat p {
        margin: 2px 0 0;
        font-size: 18px;
        font-weight: 800
    }

    /* Sections */
    .section {
        margin: 36px 0
    }

    .section h2 {
        font-weight: 800;
        font-size: clamp(20px, 3vw, 28px);
        margin: 0 0 12px
    }

    .lead {
        color: var(--muted)
    }

    /* Potensi */
    .potensi {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px
    }

    .card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 18px -12px rgba(2, 6, 23, .15)
    }

    .card img {
        width: 100%;
        height: 160px;
        object-fit: cover;
        display: block
    }

    .card .content {
        padding: 14px
    }

    .card h3 {
        margin: 0 0 6px
    }

    .muted {
        color: var(--muted)
    }

    /* Peta */
    #map {
        width: 100%;
        height: 380px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e5e7eb
    }

    /* Timeline */
    .timeline {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px
    }

    .tl {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 16px
    }

    /* Footer */
    footer {
        background: #0b0e11;
        color: #fff;
        margin-top: 24px
    }

    .footer-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1120px;
        margin: 0 auto;
        padding: 16px
    }

    /* Responsive */
    @media (max-width:1024px) {
        .quick-stats {
            grid-template-columns: repeat(2, 1fr)
        }

        .potensi {
            grid-template-columns: repeat(2, 1fr)
        }

        .timeline {
            grid-template-columns: 1fr
        }
    }

    @media (max-width:640px) {
        .hero-media {
            height: 56vh
        }

        .quick-stats {
            grid-template-columns: 1fr
        }

        .card img {
            height: 140px
        }
    }


    .potensi .card-link {
        display: block;
        text-decoration: none;
        color: inherit;
        width: 300px;
    }

    .potensi .card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        transition: transform 220ms ease, box-shadow 220ms ease;
        will-change: transform;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .potensi .card img {
        display: block;
        width: 100%;
        height: 180px;
        object-fit: cover;
    }

    .potensi .card .content {
        padding: 14px;
        flex: 1 1 auto;
    }

    .potensi .card-link:focus .card,
    .potensi .card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
    }

    .potensi .card:active {
        transform: translateY(-2px) scale(0.995);
    }

    @media (max-width: 640px) {
        .potensi .card-link {
            width: 100%;
        }

        .potensi .card img {
            height: 160px;
        }
    }
</style>

<body>
    @include('partials.header')
    <main>
        <div class="container">

            <!-- HERO -->
            <section class="hero" aria-label="Gambaran umum Papua Selatan">
                <div class="hero-media">
                    <!-- Bisa ganti ke video jika ada -->
                    <video autoplay muted loop playsinline>
                        <source src="assets/videos/papua-selatan.mp4" type="video/mp4" />
                    </video> -->
                    <img src="assets/images/hero-papua.jpg" alt="Pemandangan Papua Selatan">
                    <div class="hero-overlay">
                        <div class="hero-content">
                            <h1>Provinsi Papua Selatan</h1>
                            <p>Bumi Anim Ha – Kaya akan keragaman budaya, alam, dan potensi ekonomi berkelanjutan.</p>
                            <a href="#peta" class="btn">Lihat Peta</a>
                            <a href="#potensi" class="btn btn-outline">Potensi Daerah</a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Quick Stats -->
            <section class="quick-stats" aria-label="Statistik ringkas">
                <div class="stat">
                    <div class="ico">🌐</div>
                    <div>
                        <h3>Luas Wilayah</h3>
                        <p> 117.849 km² km² <span class="muted"></span></p>
                    </div>
                </div>
                <div class="stat">
                    <div class="ico">👥</div>
                    <div>
                        <h3>Penduduk</h3>
                        <p> 542.075 jiwa <span class="muted"></span></p>
                    </div>
                </div>
                <div class="stat">
                    <div class="ico">🏙️</div>
                    <div>
                        <h3>Ibu Kota</h3>
                        <p>Merauke</p>
                    </div>
                </div>
                <div class="stat">
                    <div class="ico">📍</div>
                    <div>
                        <h3>Kabupaten</h3>
                        <p>Merauke, Asmat, Mappi, Boven Digoel</p>
                    </div>
                </div>
            </section>

            <!-- Profil Singkat -->
            <section class="section" id="profil">
                <h2>Profil Singkat</h2>
                <p class="lead">Provinsi Papua Selatan merupakan salah satu provinsi termuda di Indonesia (dibentuk
                    tahun 2022)
                    dengan empat kabupaten: Merauke, Asmat, Mappi, dan Boven Digoel. Wilayah ini memiliki potensi besar
                    pada
                    sektor pertanian, perikanan, serta pariwisata alam dan budaya.</p>
            </section>

            <!-- Leaflet assets (dalam body agar tidak mengubah <head>) -->
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
                integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

            <!-- Peta Interaktif -->
            <section class="section" id="peta" aria-label="Peta interaktif Papua Selatan">
                <h2>Peta Interaktif</h2>
                <p class="lead">Klik penanda pada peta untuk melihat ringkasan tiap kabupaten.</p>
                <div id="map" role="application" aria-label="Peta Papua Selatan"></div>
            </section>

            <!-- Potensi Unggulan -->
            <section class="section" id="potensi" aria-label="Potensi unggulan daerah">
                <h2>Potensi Unggulan</h2>
                <div class="potensi">
                    @foreach ($profiles as $profil)
                        <article class="card" href="{{ $profil->link }}" target="_blank">
                            <img src="{{ $profil->image ? asset('storage/' . $profil->image) : asset('assets/img/default.jpg') }}"
                                alt="Foto {{ $profil->name }}">
                            <div class="content">
                                <h3>
                                    <span class="font-bold">{{ $profil->title }}</span>
                                </h3>
                                <p>{{ $profil->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- Linimasa -->
            <section class="section" aria-label="Linimasa pembentukan provinsi">
                <h2>Linimasa Singkat</h2>
                <div class="timeline">
                    <div class="tl">
                        <h3>2022</h3>
                        <p>Pembentukan Provinsi Papua Selatan melalui ketentuan perundang-undangan.</p>
                    </div>
                    <div class="tl">
                        <h3>2023–2024</h3>
                        <p>Penataan kelembagaan, OPD, dan layanan dasar.</p>
                    </div>
                    <div class="tl">
                        <h3>2025+</h3>
                        <p>Fokus pada penguatan data, digitalisasi layanan, dan investasi berkelanjutan.</p>
                    </div>
                </div>
            </section>

            <!-- Dokumen & Data -->
            <section class="section" aria-label="Dokumen dan data">
                <h2>Dokumen & Data</h2>
                <p class="lead">Unduhan dokumen publikasi dan data statistik akan tersedia di sini.</p>
                <ul>
                    <li><a href="https://papuaselatan.go.id/dokumen/">Profil Statistik Papua Selatan (BPS) – PDF</a>
                    </li>
                    <li><a href="#">Rencana Pembangunan Jangka Menengah Daerah – PDF</a></li>
                    <li><a href="#">Peta Tematik (wilayah, pendidikan, kesehatan) – ZIP</a></li>
                </ul>
            </section>

        </div>
    </main>

    <footer>
        <div class="footer-container">
            <p>&copy; 2025 Pemerintah Provinsi Papua Selatan</p>
            <p><a href="contact.html" style="color:#fff;">Kontak</a> | <a href="map.html" style="color:#fff;">Peta</a>
            </p>
        </div>
    </footer>

    <script>
        // Toggle menu (mobile) - tidak mengubah struktur header
        document.getElementById('menu-toggle')?.addEventListener('click', function () {
            const list = document.querySelector('#main-nav .nav-list');
            if (!list) return;
            const isShown = getComputedStyle(list).display !== 'none';
            list.style.display = isShown ? 'none' : 'flex';
            list.style.flexDirection = 'column';
            list.style.gap = '10px';
            list.style.background = '#fff';
            list.style.position = 'absolute';
            list.style.top = '60px';
            list.style.right = '16px';
            list.style.padding = '12px';
            list.style.border = '1px solid #e5e7eb';
            list.style.borderRadius = '10px';
            list.style.boxShadow = '0 10px 24px -12px rgba(2,6,23,.2)';
        });

        // Peta Leaflet
        (function () {
            const mapEl = document.getElementById('map');
            if (!mapEl || typeof L === 'undefined') return;
            const map = L.map('map');
            const center = [-7.9, 140.4];
            map.setView(center, 6);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const kab = [
                { name: 'Merauke (Ibu Kota)', coord: [-8.493, 140.401], desc: 'Pusat pemerintahan dan lumbung pangan.' },
                { name: 'Asmat (Agats)', coord: [-5.540, 138.130], desc: 'Sentra budaya dan seni ukir Asmat.' },
                { name: 'Mappi (Kepi)', coord: [-7.092, 139.667], desc: 'Pengembangan pertanian rawa dan perikanan darat.' },
                { name: 'Boven Digoel (Tanah Merah)', coord: [-6.089, 140.303], desc: 'Potensi kehutanan dan pariwisata sejarah.' }
            ];
            kab.forEach(k => L.marker(k.coord).addTo(map).bindPopup(`<strong>${k.name}</strong><br>${k.desc}`));
        })();
    </script>

    <script>
        fetch("partials/header.html")
            .then(response => response.text())
            .then(data => {
                document.getElementById("header").innerHTML = data;
                const currentPage = window.location.pathname.split("/").pop();
                document.querySelectorAll("#header .nav-list li a").forEach(link => {
                    if (link.getAttribute("href") === currentPage) {
                        link.classList.add("active");
                    }
                });
            })
            .catch(error => console.error("Gagal memuat header:", error));
    </script>
</body>

</html>