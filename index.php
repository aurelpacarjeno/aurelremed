<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Barang Lab Komputer</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #fff5f6;
            --primary-pink: #ffb7c5;
            --dark-pink: #ff85a2;
            --soft-pink: #ffe3e8;
            --text-color: #4a3b3d;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            padding: 2rem;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1000px;
            background: var(--white);
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(255, 183, 197, 0.2);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            border-bottom: 2px dashed var(--soft-pink);
            padding-bottom: 1.5rem;
        }

        h1 {
            font-size: 1.8rem;
            color: var(--dark-pink);
            font-weight: 700;
        }

        .btn {
            background-color: var(--primary-pink);
            color: var(--white);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-size: 0.9rem;
        }

        .btn:hover {
            background-color: var(--dark-pink);
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
            border-radius: 8px;
            margin-right: 5px;
        }

        .btn-danger {
            background-color: #ffccd5;
            color: #ff4d6d;
        }

        .btn-danger:hover {
            background-color: #ff4d6d;
            color: white;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th {
            background-color: var(--soft-pink);
            color: var(--dark-pink);
            text-align: left;
            padding: 1rem;
            font-weight: 600;
        }

        th:first-child { border-top-left-radius: 12px; border-bottom-left-radius: 12px; }
        th:last-child { border-top-right-radius: 12px; border-bottom-right-radius: 12px; }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--soft-pink);
            font-size: 0.95rem;
        }

        tr:hover td {
            background-color: #fff9fa;
        }

        .badge {
            padding: 0.3rem 0.6rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-baik { background-color: #e8f5e9; color: #2e7d32; }
        .badge-ringan { background-color: #fff3e0; color: #ef6c00; }
        .badge-berat { background-color: #ffebee; color: #c62828; }

        /* Modal Modern Styling */
        .modal {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(74, 59, 61, 0.3);
            backdrop-filter: blur(4px);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
            z-index: 100;
        }

        .modal.active {
            opacity: 1;
            pointer-events: auto;
        }

        .modal-content {
            background: var(--white);
            padding: 2rem;
            border-radius: 20px;
            width: 100%;
            max-width: 450px;
            transform: translateY(-20px);
            transition: all 0.3s ease;
        }

        .modal.active .modal-content {
            transform: translateY(0);
        }

        .modal-header {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark-pink);
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: space-between;
        }

        .close-modal {
            cursor: pointer;
            color: #ccc;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid var(--soft-pink);
            border-radius: 12px;
            outline: none;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: var(--dark-pink);
            box-shadow: 0 0 8px rgba(255, 133, 162, 0.2);
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <div>
            <h1>Lab Komputer Item</h1>
            <p style="font-size: 0.85rem; color: #aaa; margin-top: 0.2rem;">Kelola inventaris perangkat dengan penuh cinta bersama aureel</p>
        </div>
        <button class="btn" onclick="openModal('add')">+ Tambah Perangkat</button>
    </header>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Perangkat</th>
                <th>Jumlah</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id DESC");
            if (mysqli_num_rows($result) == 0) {
                echo "<tr><td colspan='5' style='text-align:center; color: #aaa;'>Belum ada perangkat yang terdaftar (.•́ _ •̀.)</td></tr>";
            }
            while ($row = mysqli_fetch_assoc($result)) {
                $badge_class = 'badge-baik';
                if ($row['kondisi'] == 'Rusak Ringan') $badge_class = 'badge-ringan';
                if ($row['kondisi'] == 'Rusak Berat') $badge_class = 'badge-berat';
            ?>
            <tr>
                <td style="font-weight: 600; color: var(--dark-pink);"><?= $row['kode_barang']; ?></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['jumlah']; ?> Pcs</td>
                <td><span class="badge <?= $badge_class; ?>"><?= $row['kondisi']; ?></span></td>
                <td>
                    <button class="btn btn-sm" onclick="editBarang(<?= htmlspecialchars(json_encode($row)); ?>)">Ubah</button>
                    <a href="proses.php?aksi=hapus&id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus item cantik ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<div class="modal" id="deviceModal">
    <div class="modal-content">
        <div class="modal-header">
            <span id="modalTitle">Tambah Perangkat 🎀</span>
            <span class="close-modal" onclick="closeModal()">&times;</span>
        </div>
        <form id="modalForm" action="proses.php?aksi=tambah" method="POST">
            <input type="hidden" name="id" id="itemId">
            
            <div class="form-group">
                <label for="kode_barang">Kode Perangkat</label>
                <input type="text" name="kode_barang" id="kode_barang" class="form-control" placeholder="Contoh: PC-01" required>
            </div>
            
            <div class="form-group">
                <label for="nama_barang">Nama Perangkat</label>
                <input type="text" name="nama_barang" id="nama_barang" class="form-control" placeholder="Contoh: Monitor Pink" required>
            </div>
            
            <div class="form-group">
                <label for="jumlah">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" placeholder="0" required>
            </div>
            
            <div class="form-group">
                <label for="kondisi">Kondisi</label>
                <select name="kondisi" id="kondisi" class="form-control" required>
                    <option value="Baik">Sangat Baik</option>
                    <option value="Rusak Ringan">Baik</option>
                    <option value="Rusak Berat">Rusak</option>
                </select>
            </div>
            
            <button type="submit" class="btn" style="width: 100%; justify-content: center; margin-top: 1rem;">Simpan Perubahan ✨</button>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('deviceModal');
    const form = document.getElementById('modalForm');
    const modalTitle = document.getElementById('modalTitle');

    function openModal(mode) {
        modal.classList.add('active');
        if(mode === 'add') {
            modalTitle.innerText = "Tambah Perangkat 🎀";
            form.action = "proses.php?aksi=tambah";
            form.reset();
            document.getElementById('itemId').value = "";
        }
    }

    function closeModal() {
        modal.classList.remove('active');
    }

    function editBarang(data) {
        openModal('edit');
        modalTitle.innerText = "Ubah Perangkat";
        form.action = "proses.php?aksi=ubah";
        
        // Isi data ke form
        document.getElementById('itemId').value = data.id;
        document.getElementById('kode_barang').value = data.kode_barang;
        document.getElementById('nama_barang').value = data.nama_barang;
        document.getElementById('jumlah').value = data.jumlah;
        document.getElementById('kondisi').value = data.kondisi;
    }

    // Menutup modal jika klik di luar area modal content
    window.onclick = function(event) {
        if (event.target == modal) {
            closeModal();
        }
    }
</script>

</body>
</html>