<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Gubernur - Papua Selatan</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    @include('partials.header')

    <main>
        <section class="profile-page profile-section-bg">
            <div class="container">
                <h1 style="text-align: center; margin-top: 50px; font-size: 36px; font-weight: bold; color: white;">
                    Gubernur
                </h1>

                @if($gubernur)
                    <div class="profile-card">
                        <img src="{{ $gubernur->image ? asset('storage/' . $gubernur->image) : asset('assets/img/default.jpg') }}"
                            alt="Foto {{ $gubernur->name }}" class="profile-photo">

                        <div class="profile-info">
                            <h2>{{ $gubernur->name }}</h2>
                            <p>{{ $gubernur->biografi }}</p>
                            <p>&nbsp;</p>
                            <p><strong>RIWAYAT JABATAN PEMERINTAHAN</strong></p>
                            @if($gubernur->riwayatJabatans->count() > 0)
                                <ul>
                                    @foreach ($gubernur->riwayatJabatans as $riwayatjabatan)
                                        <li>{{ $riwayatjabatan->jabatan }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <p>Belum ada riwayat jabatan.</p>
                            @endif
                        </div>
                    </div>
                @else
                    <p style="color:white; text-align:center; margin-top:20px;">Data Gubernur belum tersedia.</p>
                @endif
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-container">
            <p>&copy; 2025 Pemerintah Provinsi Papua Selatan</p>
            <p><a href="contact.html">Kontak</a> | <a href="map.html">Peta</a></p>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>

</html>