<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data OPD - Papua Selatan</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        /* ====== OPD PAGE STYLES (scoped, non-intrusive) ====== */
        .opd-page {
            padding: 36px 0;
        }

        .opd-toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 16px;
        }

        .opd-toolbar input,
        .opd-toolbar select,
        .opd-toolbar button {
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            min-width: 180px;
            background: #fff;
        }

        .opd-toolbar button {
            cursor: pointer;
            min-width: auto;
        }

        .opd-toolbar .spacer {
            flex: 1 1 auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        thead th {
            text-align: left;
            font-weight: 700;
            padding: 10px 12px;
            color: #555;
        }

        tbody tr {
            background: #fafafa;
            border: 1px solid #eee;
        }

        tbody td {
            padding: 12px;
            vertical-align: center;
        }

        tbody tr td:first-child {
            border-radius: 12px 0 0 12px;
        }

        tbody tr td:last-child {
            border-radius: 0 12px 12px 0;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            background: #eef;
            border: 1px solid #dde;
        }

        .status-ok,
        .status-na {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 12px;
            white-space: nowrap;
            vertical-align: middle;
            margin-right: 6px;
        }

        .status-ok {
            background: #e7f7ef;
            border: 1px solid #c7ebdc;
            color: #0a7a53;
        }

        .status-na {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            color: #6b7280;
        }

        a:hover {
            color: #005eff;
        }

        .container {
            max-width: 1200px;
            margin-inline: auto;
            padding-inline: 16px;
        }

        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }

        .card-wrap {
            gap: 16px;
        }

        .card {
            border: 1px solid #eee;
            border-radius: 12px;
            background: #fff;
            padding: 16px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            text-align: left;
        }

        .card-img {
            max-width: 120px;
            max-height: 120px;
            object-fit: contain;
            margin-bottom: 12px;
            vertical-align: center;
        }

        .opd-img {
            width: 160px;
            height: 65px;
            object-fit: contain;
            border-radius: 0px;
        }

        /* === Aturan untuk Kontrol Tampilan Menggunakan Kelas Induk (Desktop) === */
        #tableView {
            display: block;
        }

        #cardView {
            display: none;
        }

        main.view-mode-card #tableView {
            display: none;
        }

        main.view-mode-card #cardView {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }

        @media (min-width: 1280px) {
            main.view-mode-card #cardView {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        /* === Style untuk Tombol Pengalih Tampilan === */
        .view-switcher {
            display: flex;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin-left: 10px;
        }

        .view-switcher button {
            padding: 8px 10px;
            border: none;
            background-color: #fff;
            cursor: pointer;
            min-width: auto;
            border-radius: 0;
            line-height: 1;
            color: #333;
        }

        .view-switcher button:not(:last-child) {
            border-right: 1px solid #ddd;
        }

        .view-switcher button.active {
            background-color: #eaf2ff;
            color: #005eff;
        }

        .view-switcher button:hover:not(.active) {
            background-color: #f5f5f5;
        }

        /* === Aturan untuk Tampilan Mobile === */
        @media (max-width: 768px) {

            /* Sembunyikan tombol di mode mobile */
            .view-switcher {
                display: none;
            }

            /* [INI PERUBAHANNYA] Otomatis alihkan ke mode kartu di mobile */
            #tableView {
                display: none;
            }

            #cardView {
                display: grid;
                /* Tampilkan card view */
                grid-template-columns: 1fr;
                /* Pastikan hanya 1 kolom di mobile */
            }
        }

        .table-wrap table {
            border-collapse: separate;
            border-spacing: 0 12px;
            width: 100%;
        }

        .table-wrap tbody tr {
            background-color: #ffffff;
            border-bottom: none;
            box-shadow: 0 3px 5px rgba(0, 0, 0, 0.05);
            border-radius: 10px;
        }

        .opd-toolbar select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            position: relative;
            background: #fff url("data:image/svg+xml;utf8,<svg fill='%2364748b' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>") no-repeat right 12px center/18px 18px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 10px 40px 10px 14px;
            font-size: 14px;
            color: #374151;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .opd-toolbar select:hover {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .opd-toolbar select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.3);
        }

        .opd-toolbar option {
            padding: 10px;
            font-size: 14px;
        }

        .page-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            margin: 24px auto;
            max-width: 1300px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>

<body>
    @include('partials.header')

    <main class="container opd-page" id="content">
        <h1 style="margin:0 0 12px">Data OPD Provinsi Papua Selatan</h1>

        <div class="opd-toolbar" role="region" aria-label="Filter dan pencarian">
            <label for="q" class="sr-only">Cari OPD</label>
            <input id="q" type="search" placeholder="Cari OPD… (mis. Kominfo, Bakesbangpol)" autocomplete="off" />

            <label for="kategori" class="sr-only">Kategori</label>
            <select id="kategori">
                <option value="ALL">Semua Kategori</option>
                <option value="Sekretariat">Sekretariat</option>
                <option value="Dinas">Dinas</option>
                <option value="Badan">Badan</option>
                <option value="Inspektorat">Inspektorat</option>
            </select>

            <label for="status" class="sr-only">Status Website</label>
            <select id="status">
                <option value="ALL">Semua Status</option>
                <option value="Situs aktif">Situs tersedia</option>
                <option value="Situs belum ada">Situs belum ada</option>
            </select>

            <label for="sort" class="sr-only">Urutkan</label>
            <select id="sort">
                <option value="az">Urutkan A → Z</option>
                <option value="za">Urutkan Z → A</option>
            </select>

            <span class="spacer"></span>

            <div class="view-switcher">
                <button id="tableViewBtn" class="active" title="Tampilan Tabel">Tabel</button>
                <button id="cardViewBtn" title="Tampilan Kartu">Kartu</button>
            </div>

            <button id="export">Ekspor CSV</button>
            <span id="counter" style="color:#64748b"></span>
        </div>

        <div class="table-wrap" id="tableView">
            <table aria-describedby="counter">
                <thead>
                    <tr>
                        <th>OPD</th>
                        <th></th>
                        <th>Kategori</th>
                        <th>Website</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="tbody"></tbody>
            </table>
        </div>

        <div class="card-wrap" id="cardView"></div>

    </main>

    <script>
        const OPD = @json($opd);

        const el = (s) => document.querySelector(s);
        const tbody = el("#tbody");
        const counter = el("#counter");

        let state = { q: "", kategori: "ALL", status: "ALL", sort: "az" };

        function normalize(s) {
            return (s || "").toString().toLowerCase().normalize("NFD").replace(/\p{Diacritic}/gu, "");
        }

        function applyFilters() {
            let rows = OPD.slice();

            if (state.q) {
                const qn = normalize(state.q);
                rows = rows.filter(r => normalize(r.OPD).includes(qn));
            }
            if (state.kategori !== "ALL") {
                rows = rows.filter(r => r.category === state.kategori);
            }
            if (state.status !== "ALL") {
                rows = rows.filter(r => r.status === state.status);
            }
            rows.sort((a, b) => state.sort === "az" ? a.OPD.localeCompare(b.OPD) : b.OPD.localeCompare(a.OPD));
            return rows;
        }

        function render() {
            const data = applyFilters();
            counter.textContent = `${data.length} dari ${OPD.length} OPD`;

            if (data.length === 0) {
                // Tampilkan pesan "Data belum tersedia" di tampilan tabel
                tbody.innerHTML = `<tr><td colspan="5" style="text-align: center; color: #888; padding: 20px;">Data belum tersedia</td></tr>`;

                // Tampilkan pesan "Data belum tersedia" di tampilan kartu
                document.getElementById("cardView").innerHTML = `<div style="text-align: center; color: #888; padding: 20px;">Data belum tersedia</div>`;
            } else {
                // Tampilkan data di tampilan tabel jika ada
                tbody.innerHTML = data.map(r => {
                    const img = r.image ? `<img src="/storage/${r.image}" alt="${r.OPD}" class="opd-img">` : "—";
                    const link = r.link ? `<a href="${r.link}" target="_blank" rel="noopener">${r.link}</a>` : "—";
                    const statusBadge = r.status === "Situs aktif" ? '<span class="status-ok">Situs aktif</span>' : '<span class="status-na">Situs belum ada</span>';
                    return `<tr>
                        <td>${img}</td>
                        <td><a href="${r.link || '#'}" target="_blank" rel="noopener">${r.OPD}</a></td>
                        <td><span class="badge">${r.category}</span></td>
                        <td>${link}</td>
                        <td>${statusBadge}</td>
                    </tr>`;
                }).join("");

                // Tampilkan data di tampilan kartu jika ada
                document.getElementById("cardView").innerHTML = data.map(r => {
                    const link = r.link ? `<a href="${r.link}" target="_blank" rel="noopener">${r.link}</a>` : "—";
                    const statusBadge = r.status === "Situs aktif" ? '<span class="status-ok">Situs aktif</span>' : '<span class="status-na">Situs belum ada</span>';
                    return `
                    <div class="card">
                        ${r.image ? `<img src="/storage/${r.image}" alt="${r.OPD}" class="card-img">` : ""}
                        <h3>${r.OPD}</h3>
                        <div><span class="badge">${r.category}</span></div>
                        <div>Website: ${link}</div>
                        <div>Status: ${statusBadge}</div>
                    </div>`;
                }).join("");
            }
        }

        // --- Event binding ---
        el("#q").addEventListener("input", e => { state.q = e.target.value; render(); });
        el("#kategori").addEventListener("change", e => { state.kategori = e.target.value; render(); });
        el("#status").addEventListener("change", e => { state.status = e.target.value; render(); });
        el("#sort").addEventListener("change", e => { state.sort = e.target.value; render(); });

        // --- Switcher ---
        const mainContent = document.getElementById('content');
        const tableViewBtn = document.getElementById('tableViewBtn');
        const cardViewBtn = document.getElementById('cardViewBtn');

        tableViewBtn.addEventListener('click', () => {
            mainContent.classList.remove('view-mode-card');
            tableViewBtn.classList.add('active');
            cardViewBtn.classList.remove('active');
        });

        cardViewBtn.addEventListener('click', () => {
            mainContent.classList.add('view-mode-card');
            cardViewBtn.classList.add('active');
            tableViewBtn.classList.remove('active');
        });

        // --- Export CSV ---
        el("#export").addEventListener("click", () => {
            const data = applyFilters();
            const rows = [["Nama OPD", "Kategori", "Website", "Status"]].concat(
                data.map(o => [o.OPD, o.category, o.link || "", o.status])
            );
            const csv = rows.map(r => r.map(v => `"${(v || "").replace(/"/g, '""')}"`).join(";")).join("\n");
            const blob = new Blob([csv], { type: "text/csv;charset=utf-8;" });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            const today = new Date().toISOString().split("T")[0];
            a.download = `data-opd-papua-selatan-${today}.csv`;
            a.click();
            URL.revokeObjectURL(url);
        });

        // initial render
        render();
    </script>
</body>

</html>