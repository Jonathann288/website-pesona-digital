<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kabupaten Carousel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* -- Pengaturan Dasar & Skema Warna -- */
        :root {
            --primary-color: #4a6cf7;
            --background-color: #f4f7f9;
            --card-background: #ffffff;
            --text-color: #333333;
            --subtle-text-color: #777777;
            --border-color: #e0e0e0;
            --shadow-color: rgba(0, 0, 0, 0.05);
            --danger-color: #f44336;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
        }

        /* -- Layout Utama (Sidebar & Konten) -- */
        .sidebar {
            width: 250px;
            background-color: var(--card-background);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid var(--border-color);
        }

        .content {
            margin-left: 250px;
            padding: 30px;
            width: calc(92% - 250px);
        }

        /* -- Desain Kartu untuk Konten -- */
        .card {
            background-color: var(--card-background);
            border-radius: 12px;
            padding: 25px 30px;
            box-shadow: 0 4px 20px var(--shadow-color);
            width: 100%;
            /* ✅ Tambah ini */
            overflow-x: auto;
            /* ✅ Supaya scroll horizontal muncul kalau kepanjangan */
        }

        .card-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
        }

        /* -- Desain Tabel Modern -- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        thead th {
            text-align: left;
            font-size: 12px;
            color: var(--subtle-text-color);
            text-transform: uppercase;
            font-weight: 500;
            padding: 12px 15px;
            border-bottom: 2px solid var(--border-color);
        }

        tbody td {
            padding: 20px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        tbody td a {
            color: var(--primary-color);
            text-decoration: none;
        }

        tbody td a:hover {
            text-decoration: underline;
        }

        .actions {
            gap: 8px;
            justify-content: center;
            /* center alignment */
            align-items: center;
        }


        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
            gap: 6px;
        }

        .btn-primary {
            background-color: #ff6f00;
            color: white;
        }

        .btn-primary:hover {
            background-color: #994200ff;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #f4f4f4;
            color: #555;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
            transform: translateY(-2px);
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: #d32f2f;
            transform: translateY(-2px);
        }

        /* -- Modal dengan animasi modern -- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(4px);
            background-color: rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }

        .modal-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: white;
            padding: 25px 30px;
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            transform: translateY(50px);
            opacity: 0;
            transition: all 0.4s ease;
            animation: scaleIn 0.3s ease forwards;
        }

        .modal-overlay.show .modal {
            transform: translateY(0);
            opacity: 1;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            color: #333333;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #aaa;
            transition: color 0.2s ease;
        }

        .close-btn:hover {
            color: var(--danger-color);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.2);
            outline: none;
        }

        .text-danger {
            color: var(--danger-color);
            font-size: 12px;
            margin-top: 4px;
        }
    </style>
</head>

<body>
    <div class="container">

        @include('partials.sidebar')

        <div class="content">
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h2>Manajemen Kabupaten Carousel</h2>
                    <button id="openModalBtn" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Data
                    </button>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Link</th>
                            <th>Edit/Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($carousels as $carousel)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $carousel->title }}</td>
                                <td>
                                    @if ($carousel->image)
                                        <img src="{{ asset('storage/' . $carousel->image) }}" width="80">
                                    @endif
                                </td>
                                <td>{{ $carousel->description }}</td>
                                <td>{{ $carousel->link }}</td>
                                <td class="actions">
                                    <button class="btn btn-primary"
                                        onclick="openEditModal({{ $carousel->id }}, '{{ $carousel->title }}', '{{ $carousel->description }}', '{{ $carousel->link }}')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('carouselKabupaten.destroy', $carousel->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Yakin hapus data ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Modal Edit Data -->
            <div id="edit-data-modal" class="modal-overlay">
                <div class="modal">
                    <div class="modal-header">
                        <h2>Edit Data</h2>
                        <button type="button" id="closeEditModalBtn" class="close-btn">&times;</button>
                    </div>
                    <form id="editForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>Judul</label>
                            <input type="text" id="editTitle" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea id="editDescription" name="description" class="form-control" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Link</label>
                            <input type="text" id="editLink" name="link" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="editImage">Ganti Gambar Background</label>
                            <input type="file" id="editImage" name="image" class="form-control" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                        </div>
                        <div class="modal-footer">
                            <button type="button" id="cancelEditModalBtn" class="btn btn-secondary">Batal</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Data -->
    <div id="add-data-modal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h2>Tambah Data Carousel Baru</h2>
                <button id="closeModalBtn" class="close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <form action="{{ route('carouselKabupaten.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="4"
                            required>{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="link">Link</label>
                        <input type="text" id="link" name="link" class="form-control" placeholder="https://example.com"
                            value="{{ old('link') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="image">Upload Gambar Background</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" id="cancelModalBtn" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script>
        // Modal Tambah Data
        const openModalBtn = document.getElementById('openModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const cancelModalBtn = document.getElementById('cancelModalBtn');
        const modal = document.getElementById('add-data-modal');

        function openModal() {
            modal.classList.add('show');
        }
        function closeModal() {
            modal.classList.remove('show');
        }

        openModalBtn.addEventListener('click', openModal);
        closeModalBtn.addEventListener('click', closeModal);
        cancelModalBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });

        // Jika ada error validasi Laravel, buka modal otomatis
        @if($errors->any())
            openModal();
        @endif

        // Modal Edit Data
        const editModal = document.getElementById('edit-data-modal');
        const editForm = document.getElementById('editForm');
        const closeEditModalBtn = document.getElementById('closeEditModalBtn');
        const cancelEditModalBtn = document.getElementById('cancelEditModalBtn');

        function openEditModal(id, title, description, link) {
            editForm.action = `/kabupaten-carousel/${id}`;
            document.getElementById('editTitle').value = title;
            document.getElementById('editDescription').value = description;
            document.getElementById('editLink').value = link;
            editModal.classList.add('show');
        }
        function closeEditModal() {
            editModal.classList.remove('show');
        }

        closeEditModalBtn.addEventListener('click', closeEditModal);
        cancelEditModalBtn.addEventListener('click', closeEditModal);

    </script>
</body>

</html>