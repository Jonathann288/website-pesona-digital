<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buletin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

        .btn-danger {
            background-color: #ff1100;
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
            overflow-y: auto;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
            transform: translateY(50px);
            opacity: 0;
            transition: all 0.4s ease;
            animation: scaleIn 0.3s ease forwards;
        }

        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 10px;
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
    </style>
</head>

<body>
    @include('partials.sidebar')
    <div class="content">
        <div class="card">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                <h2>Manajemen Buletin</h2>
                <button id="openModalBtn" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Buletin
                </button>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Foto</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buletins as $buletin)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $buletin->title }}</td>
                            <td>
                                @if ($buletin->image)
                                    <img src="{{ asset('storage/' . $buletin->image) }}" width="80">
                                @endif
                            </td>
                            <td>{{ $buletin->date }}</td>
                            <td>{!! $buletin->description !!}</td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick="openEditModal(
                                                        '{{ $buletin->id }}',
                                                        `{{ addslashes($buletin->title) }}`,
                                                        '{{ $buletin->date }}',
                                                        `{{ addslashes($buletin->description) }}`,
                                                        '{{ route('buletinAdmin.update', $buletin->id) }}'
                                                    )">
                                    <i class="fas fa-edit"></i>
                                </button>

                                <form action="{{ route('buletinAdmin.destroy', $buletin->id) }}" method="POST"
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
                    <h2>Edit Buletin</h2>
                    <button type="button" id="closeEditModalBtn" class="close-btn">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="editForm" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="editImage">Foto</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="editJudul">Judul</label>
                            <input type="text" id="editJudul" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="editDate">Tanggal</label>
                            <input type="date" id="editDate" name="date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="editDeskripsi">Deskripsi</label>
                            <textarea id="editDeskripsi" name="description" class="form-control" rows="4"></textarea>
                        </div>

                        <div class="modal-footer" style="text-align: right; margin-top: 20px;">
                            <button type="button" id="cancelEditModalBtn" class="btn btn-secondary">Batal</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div id="add-data-modal" class="modal-overlay">
            <div class="modal">
                <div class="modal-header">
                    <h2>Tambah Buletin</h2>
                    <button id="closeModalBtn" class="close-btn">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="addForm" action="{{ route('buletinAdmin.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="title">Judul</label>
                            <input type="text" name="title" class="form-control" placeholder="Judul" required>
                        </div>

                        <div class="form-group">
                            <label for="date">Tanggal</label>
                            <input type="date" id="date" name="date" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Gambar</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea id="description" name="description" class="form-control"
                                placeholder="Deskripsi"></textarea>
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

    <!-- Script Modal -->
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

        function openEditModal(id, judul, tanggal, deskripsi, updateUrl) {
            editForm.action = updateUrl;
            document.getElementById('editJudul').value = judul;
            document.getElementById('editDate').value = tanggal;

            if (CKEDITOR.instances['editDeskripsi']) {
                CKEDITOR.instances['editDeskripsi'].setData(deskripsi);
            } else {
                document.getElementById('editDeskripsi').value = deskripsi;
            }

            editModal.classList.add('show');
        }

        closeEditModalBtn.addEventListener('click', () => editModal.classList.remove('show'));
        cancelEditModalBtn.addEventListener('click', () => editModal.classList.remove('show'));
    </script>

    <!-- CKEditor -->
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        CKEDITOR.replace('description');
        CKEDITOR.replace('editDeskripsi');

        document.getElementById('addForm').addEventListener('submit', function (e) {
            let data = CKEDITOR.instances['description'].getData().trim();
            if (data === '' || data === '<p>&nbsp;</p>') {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Deskripsi wajib diisi!',
                    confirmButtonColor: '#ff6f00'
                }).then(() => {
                    CKEDITOR.instances['description'].focus();
                });
            }
        });

        document.getElementById('editForm').addEventListener('submit', function (e) {
            let data = CKEDITOR.instances['editDeskripsi'].getData().trim();
            if (data === '' || data === '<p>&nbsp;</p>') {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Deskripsi wajib diisi!',
                    confirmButtonColor: '#ff6f00'
                }).then(() => {
                    CKEDITOR.instances['editDeskripsi'].focus();
                });
            }
        });
    </script>
</body>

</html>