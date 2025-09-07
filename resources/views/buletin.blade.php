<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portal Pemerintah Provinsi Papua Selatan</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <style>
        :root {
            --bp-bg: #1e1e1e;
            --bp-text: #f0f0f0;
            --bp-accent: #ff6f00;
            --bp-orange-light: #ff9142;
            --bp-shadow-dark: rgba(0, 0, 0, 0.4);
            --bp-card-bg: rgba(255, 255, 255, 0.05);
        }

        body.modal-open {
            overflow: hidden;
        }

        .buletin-papsel {
            background: var(--bp-bg);
            color: var(--bp-text);
            min-height: 100vh;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif;
            padding-top: 50px;
        }

        .bp-container {
            width: min(1200px, 92vw);
            margin: 0 auto;
            padding: 24px 0 56px;
            position: relative;
        }

        .bp-band {
            background: var(--bp-accent);
            height: 100px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
            z-index: -1;
        }

        .bp-title-wrap {
            position: relative;
            margin-top: -30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            text-align: center;
        }

        .bp-title {
            background: transparent;
            color: var(--bp-text);
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            font-size: 2.2rem;
            position: relative;
            display: inline-block;
        }

        .bp-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background-color: var(--bp-accent);
            margin-top: 8px;
            margin-left: auto;
            margin-right: auto;
        }

        .bp-dots {
            position: absolute;
            inset: 120px 0 auto 0;
            height: 120px;
            background-image: radial-gradient(var(--bp-text) 1.5px, transparent 2px);
            background-size: 26px 26px;
            opacity: .09;
            pointer-events: none;
        }

        .bp-grid {
            margin-top: 48px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 32px;
        }

        @media (max-width: 1024px) {
            .bp-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 720px) {
            .bp-grid {
                grid-template-columns: 1fr;
            }

            .bp-title {
                font-size: 1.8rem;
            }
        }

        .bp-card {
            background: var(--bp-card-bg);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 20px var(--bp-shadow-dark);
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .bp-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 18px 40px var(--bp-shadow-dark);
        }

        .bp-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
        }

        .bp-card .bp-body {
            display: none;
        }

        .bp-card-content {
            padding: 24px;
        }

        .bp-card-title {
            margin: 0 0 4px;
            color: var(--bp-text);
            font-size: 1.25rem;
            font-weight: 600;
            line-height: 1.3;
        }

        /* Styling baru untuk tanggal agar lebih rapi */
        .bp-card-date {
            display: block;
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
            font-style: italic;
            letter-spacing: 0.02em;
        }

        .bp-card-readmore {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--bp-accent);
            font-size: 1rem;
            font-style: italic;
            font-weight: 500;
            cursor: pointer;
            transition: color 0.3s ease, transform 0.3s ease;
            position: relative;
            padding-bottom: 2px;
        }

        .bp-card-readmore::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -3px;
            width: 0%;
            height: 1px;
            background-color: var(--bp-accent);
            transition: width 0.3s ease;
        }

        .bp-card-readmore:hover {
            color: var(--bp-orange-light);
            transform: translateX(6px);
        }

        .bp-card-readmore:hover::after {
            width: 100%;
        }

        /* Modal styling tetap sama */
        .modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.4s ease;
        }

        .modal-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: var(--bp-bg);
            border-radius: 20px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
            box-shadow: 0 15px 50px var(--bp-shadow-dark);
            transform: scale(0.9);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .modal-backdrop.show .modal-content {
            transform: scale(1);
        }

        .modal-body-scrollable {
            padding: 30px;
            overflow-y: auto;
            color: var(--bp-text);
            line-height: 1.6;
            scrollbar-width: thin;
            scrollbar-color: #fff transparent;
        }

        .modal-body-scrollable::-webkit-scrollbar {
            width: 10px;
        }

        .modal-body-scrollable::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .modal-body-scrollable::-webkit-scrollbar-thumb {
            background-color: var(--bp-accent);
            border-radius: 10px;
            border: 3px solid transparent;
            background-clip: padding-box;
        }

        .modal-body-scrollable p {
            margin: 0 0 16px;
        }

        .modal-close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--bp-text);
            font-size: 2rem;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
            z-index: 1001;
        }

        .modal-close-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            color: var(--bp-accent);
        }

        .modal-content .modal-image {
            width: 100%;
            max-height: 40vh;
            object-fit: cover;
            display: block;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }
    </style>
</head>

<body>
    @include('partials.header')
    <main class="buletin-papsel">
        <div class="bp-band"></div>

        <div class="bp-container">
            <div class="bp-title-wrap">
                <div class="bp-title">BULETIN PAPUA SELATAN</div>
            </div>

            <div class="bp-dots" aria-hidden="true"></div>
            <div class="bp-grid">
                @forelse ($buletins as $buletin)
                    <article class="bp-card bp-left">
                        <img src="{{ $buletin->image ? asset('storage/' . $buletin->image) : asset('assets/img/default.jpg') }}"
                            alt="Foto {{ $buletin->title }}">
                        <div class="bp-card-content">
                            <h3 class="bp-card-title">{{ $buletin->title }}</h3>
                            <p class="bp-card-date">{!! \Carbon\Carbon::parse($buletin->date)->format('d M Y') !!}</p>
                            <span class="bp-card-readmore">
                                Baca Selengkapnya <span>&rarr;</span>
                            </span>
                        </div>
                        <div class="bp-body">
                            <h1>{{ $buletin->title }}</h1>
                            <p class="bp-card-date">{!! \Carbon\Carbon::parse($buletin->date)->format('d M Y') !!}</p>
                            <p>{!! $buletin->description !!}</p>
                        </div>
                    </article>
                @empty
                    <div style="grid-column: 1 / -1; text-align:center; padding:40px; color:#aaa; font-style:italic;">
                        Belum ada buletin
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <div id="myModal" class="modal-backdrop">
        <div class="modal-content">
            <button class="modal-close-btn">&times;</button>
            <img id="modal-image" class="modal-image" src="" alt="">
            <div id="modal-body" class="modal-body-scrollable">
            </div>
        </div>
    </div>

    <script>
        const toggler = document.getElementById('menu-toggle');
        const navList = document.querySelector('#main-nav .nav-list');
        if (toggler && navList) {
            toggler.addEventListener('click', () => {
                navList.classList.toggle('open');
            });
        }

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

        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('myModal');
            const modalImage = document.getElementById('modal-image');
            const modalBody = document.getElementById('modal-body');
            const closeBtn = modal.querySelector('.modal-close-btn');
            const cards = document.querySelectorAll('.bp-card');

            cards.forEach(card => {
                card.addEventListener('click', (e) => {
                    e.preventDefault();
                    const imageSrc = card.querySelector('img').src;
                    const fullContent = card.querySelector('.bp-body').innerHTML;

                    modalImage.src = imageSrc;
                    modalBody.innerHTML = fullContent;
                    modal.classList.add('show');
                    document.body.classList.add('modal-open');
                });
            });

            function closeModal() {
                modal.classList.remove('show');
                document.body.classList.remove('modal-open');
            }

            closeBtn.addEventListener('click', closeModal);

            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === "Escape") {
                    closeModal();
                }
            });
        });
    </script>
</body>

</html>