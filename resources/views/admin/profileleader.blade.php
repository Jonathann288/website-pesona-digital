<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Profile Leader</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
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

        .content {
            margin-left: 250px;
            padding: 30px;
            width: calc(92% - 250px);
        }

        .card {
            background-color: var(--card-background);
            border-radius: 12px;
            padding: 25px 30px;
            box-shadow: 0 4px 20px var(--shadow-color);
            width: 100%;
            overflow-x: auto;
        }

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

        tbody tr:hover {
            background-color: #f9fafb;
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

        .btn-danger {
            background-color: #ff1100;
            color: white;
        }

        .btn-danger:hover {
            background-color: #d32f2f;
            transform: translateY(-2px);
        }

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
            max-height: 90vh;
            /* modal tidak lebih tinggi dari viewport */
            overflow-y: auto;
            /* aktifkan scroll jika konten panjang */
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
        }

        .close-btn:hover {
            color: var(--danger-color);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        /* Scroll container riwayat */
        .riwayat-scroll {
            max-height: 200px;
            /* atur tinggi maksimal */
            overflow-y: auto;
            /* biar bisa scroll */
            padding-right: 5px;
            /* biar scrollbar tidak nutup teks */
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: #fafafa;
        }
    </style>
</head>

<body>
    @include('partials.sidebar')
    <div class="content">
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Manajemen Profile Leader</h2>
                <button id="openModalBtn" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Profile
                </button>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Foto</th>
                        <th>Biografi</th>
                        <th>Status</th>
                        <th>Riwayat Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($profileleader as $profile)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $profile->name }}</td>
                            <td>
                                @if ($profile->image)
                                    <img src="{{ asset('storage/' . $profile->image) }}" width="80">
                                @endif
                            </td>
                            <td>{{ $profile->biografi }}</td>
                            <td>{{ $profile->status }}</td>
                            <td>
                                <ul>
                                    @foreach ($profile->riwayatJabatans as $rw)
                                        <li>{{ $rw->jabatan }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td>
                                <!-- Tombol Edit -->
                                <button class="btn btn-primary btn-sm" onclick="openEditModal(
                                                    '{{ $profile->id }}',
                                                    '{{ addslashes($profile->name) }}',
                                                    '{{ addslashes($profile->biografi) }}',
                                                    '{{ $profile->status }}',
                                                    '{{ json_encode($profile->riwayatJabatans->pluck('jabatan')) }}',
                                                    '{{ route('profileLeader.update', $profile->id) }}')">
                                    <i class="fas fa-edit"></i>
                                </button>


                                <!-- Tombol Hapus -->
                                <form action="{{ route('profileLeader.destroy', $profile->id) }}" method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data ini?')"><i
                                            class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal Edit -->
        <div id="edit-data-modal" class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h2>Edit Profile</h2>
                    <button type="button" id="closeEditModalBtn" class="close-btn">&times;</button>
                </div>
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="editImage">Foto</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="editName">Nama</label>
                        <input type="text" id="editName" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="editBiografi">Biografi</label>
                        <textarea id="editBiografi" name="biografi" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="editStatus">Jabatan</label>
                        <select id="editStatus" name="status" class="form-control" aria-placeholder="Select Jabatan">
                            <option value="Gubernur">Gubernur</option>
                            <option value="Wakil Gubernur">Wakil Gubernur</option>
                            <option value="Sekretaris Daerah">Sekretaris Daerah</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Riwayat Jabatan</label>
                        <div id="edit-riwayat-container" class="riwayat-scroll"></div>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="addEditRiwayat()">+ Tambah
                            Riwayat</button>
                    </div>

                    <div class="modal-footer" style="text-align: right; margin-top: 20px;">
                        <button type="button" id="cancelEditModalBtn" class="btn btn-secondary">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div id="add-data-modal" class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h2>Tambah Profile Leader</h2>
                    <button id="closeModalBtn" class="close-btn">&times;</button>
                </div>
                <div class="modal-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="image">Foto</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="name">Nama</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="biografi">Biografi</label>
                            <textarea id="biografi" name="biografi" class="form-control" rows="4"
                                required>{{ old('biografi') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="Gubernur">Gubernur</option>
                                <option value="Wakil Gubernur">Wakil Gubernur</option>
                                <option value="Sekertaris Daerah">Sekertaris Daerah</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Riwayat Jabatan</label>
                            <div id="riwayat-container" class="riwayat-scroll">
                                <input type="text" name="riwayats[]" class="form-control mb-2"
                                    placeholder="Masukkan riwayat jabatan">
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="addRiwayat()">+ Tambah
                                Riwayat</button>
                        </div>

                        <div class="modal-footer" style="text-align: right; margin-top: 20px;">
                            <button type="button" id="cancelModalBtn" class="btn btn-secondary">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    <script>
        // Modal Tambah
        const openModalBtn = document.getElementById('openModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const cancelModalBtn = document.getElementById('cancelModalBtn');
        const modal = document.getElementById('add-data-modal');

        openModalBtn.addEventListener('click', () => modal.classList.add('show'));
        closeModalBtn.addEventListener('click', () => modal.classList.remove('show'));
        cancelModalBtn.addEventListener('click', () => modal.classList.remove('show'));

        // Modal Edit
        const editModal = document.getElementById('edit-data-modal');
        const editForm = document.getElementById('editForm');
        const closeEditModalBtn = document.getElementById('closeEditModalBtn');
        const cancelEditModalBtn = document.getElementById('cancelEditModalBtn');

        function openEditModal(id, name, biografi, status, riwayats, updateUrl) {
            editForm.action = updateUrl;
            document.getElementById('editName').value = name;
            document.getElementById('editBiografi').value = biografi;
            document.getElementById('editStatus').value = status;

            // Bersihkan container riwayat
            let container = document.getElementById('edit-riwayat-container');
            container.innerHTML = '';

            // Tambahkan riwayat lama ke input
            if (riwayats) {
                let riwayatArr = JSON.parse(riwayats);
                riwayatArr.forEach(rw => {
                    let input = document.createElement('input');
                    input.type = 'text';
                    input.name = 'riwayats[]';
                    input.value = rw;
                    input.className = 'form-control mb-2';
                    container.appendChild(input);
                });
            }

            editModal.classList.add('show');
        }




        closeEditModalBtn.addEventListener('click', () => editModal.classList.remove('show'));
        cancelEditModalBtn.addEventListener('click', () => editModal.classList.remove('show'));

        function addRiwayat() {
            let container = document.getElementById('riwayat-container');
            let input = document.createElement('input');
            input.type = 'text';
            input.name = 'riwayats[]';
            input.className = 'form-control mb-2';
            input.placeholder = 'Masukkan riwayat jabatan';
            container.appendChild(input);
        }

        function addEditRiwayat() {
            let container = document.getElementById('edit-riwayat-container');
            let input = document.createElement('input');
            input.type = 'text';
            input.name = 'riwayats[]';
            input.className = 'form-control mb-2';
            input.placeholder = 'Masukkan riwayat jabatan';
            container.appendChild(input);
        }
    </script>
</body>

</html>