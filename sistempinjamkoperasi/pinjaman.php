<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Simpan Pinjam</title>
    <link rel="stylesheet" href="pinjaman.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.5);
            position: relative;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 15px;
            color: #000;
            font-size: 20px;
            cursor: pointer;
        }

        .close:hover {
            color: red;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>KOPERASI</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="pegawai.php"><i class="fas fa-users"></i> Pegawai</a></li>
            <li><a href="anggota.php"><i class="fas fa-user-friends"></i> Anggota</a></li>
            <li><a href="simpanan.php"><i class="fas fa-users"></i> Simpanan</a></li>
            <li class="active"><a href="pinjaman.php"><i class="fas fa-piggy-bank"></i> Pinjaman</a></li>
            <li><a href="angsuran.php"><i class="fas fa-money-check-alt"></i> Angsuran</a></li>
            <li><a href="#"><i class="fas fa-file-alt"></i> Laporan</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Setting</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>PINJAMAN</h1>
            <p>Beranda > Pinjaman</p>
            <button class="btn-tambah" onclick="openModal()">+ Tambah Pinjaman</button>
            <input type="text" class="search" placeholder="Cari...">
            <button class="btn-cari">Cari</button>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>No. Pinjaman</th>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th>Pinjaman</th>
                        <th>Bunga</th>
                        <th>Lama</th>
                        <th>Angsuran /bln</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data pinjaman akan ditampilkan di sini -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form Tambah Pinjaman -->
    <div id="modalForm" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Tambah Pinjaman</h2>
            <form action="tambah_pinjaman.php" method="POST">
                <label for="no_pinjaman">No. Pinjaman</label>
                <input type="text" id="no_pinjaman" name="no_pinjaman" required>

                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" required>

                <label for="anggota">Anggota</label>
                <select id="anggota" name="anggota" required>
                    <option value="">Pilih Anggota</option>
                    <?php
                    include 'db.php';
                    $anggota_query = "SELECT id_anggota, nama FROM anggota";
                    $result = mysqli_query($conn, $anggota_query);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row['id_anggota'] . "'>" . $row['nama'] . "</option>";
                    }
                    ?>
                </select>

                <label for="jumlah">Jumlah Pinjaman</label>
                <input type="number" id="jumlah" name="jumlah" required>

                <label for="bunga">Bunga (%)</label>
                <input type="number" id="bunga" name="bunga" step="0.01" required>

                <label for="lama">Lama (bulan)</label>
                <input type="number" id="lama" name="lama" required>

                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>

    <script>
        function openModal() {
            const modal = document.getElementById('modalForm');
            modal.style.display = 'flex';
        }

        function closeModal() {
            const modal = document.getElementById('modalForm');
            modal.style.display = 'none';
        }

        // Close modal when clicking outside or pressing ESC
        window.onclick = function(event) {
            const modal = document.getElementById('modalForm');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };

        window.onkeydown = function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        };
    </script>
</body>

</html>