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
    <div id="header"></div>
    <main>

        <section class="pesona-detail">
            <div class="container">
                <h1>PESONA DIGITAL</h1>
                @foreach($data as $item)
                    {!! $item->description !!}
                @endforeach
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