<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portal Pemerintah Provinsi Papua Selatan</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
</head>

<body>
    @include('partials.header')

    <main>
        <section class="hero animate-on-scroll">
            <video autoplay muted loop playsinline>
                <source src="assets/videos/hero-bg.mp4" type="video/mp4">
                Browser Anda tidak mendukung video.
            </video>

            <button class="hero-control prev" id="hero-prev-slide">&#10094;</button>
            <button class="hero-control next" id="hero-next-slide">&#10095;</button>

            <div class="hero-slides active">
                <div class="hero-slides active">
                    <div class="hero-slides">
                        @foreach ($carouselsBeranda as $index => $carouselsberanda)
                            <div class="hero-slide {{ $index == 0 ? 'active' : '' }}">
                                <div class="hero-content">
                                    <h1>{{ $carouselsberanda->title }}</h1>
                                    <p class="tagline">{{ $carouselsberanda->description }}</p>
                                    <div class="service-buttons">
                                        <a href="{{ $carouselsberanda->link }}" class="service-btn"><span>Read More</span></a>
                                    </div>  
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
        </section>

        <!-- SLIDER -->
        <section class="region-slider animate-on-scroll">
            <div class="container slider-container">
                <button class="slider-control prev" id="prev-slide">&#10094;</button>
                <button class="slider-control next" id="next-slide">&#10095;</button>

                <div class="slides">
                    @foreach($carouselsKab as $index => $carousel)
                        <div class="slide {{ $index == 0 ? 'active' : '' }}"
                            style="background-image: url('{{ asset('storage/' . $carousel->image) }}');">

                            <div class="slide-info">
                                <h1>{{ $carousel->title }}</h1>
                                <p>{{ $carousel->description }}</p>
                                <a href="{{ $carousel->link }}" class="cta" target="_blank">
                                    Kunjungi Portal
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- APPS -->
        <section class="apps-section animate-on-scroll">
            <div class="container apps-container">
                <h2>Aplikasi &amp; Kolaborasi</h2>
                <div class="apps-list">
                    <a class="app-item" href="https://bkpsdm.papuaselatan.go.id/webropeg/homepage" target="_blank"
                        rel="noopener noreferrer"><img src="assets/images/siap.png" alt="" style="width: auto"></a>
                    <a class="app-item" href="https://siapps.papuaselatan.go.id/auth" target="_blank"
                        rel="noopener noreferrer"><img src="assets/images/siaps.png" alt="" style="width: auto;"></a>
                    <a class="app-item" href="https://eoffice.papuaselatan.go.id/auth/login" target="_blank"
                        rel="noopener noreferrer"><img src="assets/images/eOffice.png" alt="" style="width: auto;"></a>
                    <a class="app-item" href="https://jdih.papuaselatan.go.id" target="_blank"
                        rel="noopener noreferrer"><img src="assets/images/jdih.png" alt="" style="width: auto;"></a>
                    <a class="app-item" href="https://www.bssn.go.id/sertifikat-elektronik/" target="_blank"
                        rel="noopener noreferrer"><img src="assets/images/balaiSertifikasi.png" alt=""
                            style="width: auto;"></a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-container">
            <p>&copy; 2025 Pemerintah Provinsi Papua Selatan</p>
            <p><a href="contact.html">Kontak</a> | <a href="map.html">Peta</a></p>
        </div>
    </footer>

    <script src="{{ asset('assets/js/script.js') }}"></script>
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