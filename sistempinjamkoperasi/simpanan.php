<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Simpanan</title>
    <link rel="stylesheet" href="simpanan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Modal Styles */
    </style>
</head>

<body>
    <div class="sidebar">
        <h2>KOPERASI</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li class=""><a href="pegawai.php"><i class="fas fa-users"></i> Pegawai</a></li>
            <li><a href="anggota.php"><i class="fas fa-user-friends"></i> Anggota</a></li>
            <li class="active"><a href="simpanan.php"><i class="fas fa-users"></i> Simpanan</a></li>
            <li><a href="pinjaman.php"><i class="fas fa-piggy-bank"></i> Pinjaman</a></li>
            <li><a href="angsuran.php"><i class="fas fa-money-check-alt"></i> Angsuran</a></li>
            <li><a href="#"><i class="fas fa-file-alt"></i> Laporan</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Setting</a></li>
        </ul>
    </div>

    <div class="container">
        <header>
            <h1>SIMPANAN</h1>
            <div class="breadcrumb">Beranda > Simpanan</div>
        </header>

        <div class="content">
            <div class="action-bar">
                <button class="btn-tambah" id="btnTambah">+ Tambah Simpanan</button>
                <form action="#" method="GET" class="search-form">
                    <input type="text" class="cari" placeholder="Cari...">
                    <button type="submit" class="btn-cari">Cari</button>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Anggota</th>
                        <th>S. Pokok</th>
                        <th>S. Wajib</th>
                        <th>S. Sukarela</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include "db.php";
                    $query = mysqli_query($conn, "SELECT * FROM simpanan");
                    $no = 1;
                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data['no_transaksi']; ?></td>
                            <td><?php echo $data['tanggal']; ?></td>
                            <td><?php echo $data['anggota']; ?></td>
                            <td><?php echo $data['simpanan_pokok']; ?></td>
                            <td><?php echo $data['simpanan_wajib']; ?></td>
                            <td><?php echo $data['simpanan_sukarela']; ?></td>
                            <td>
                                <button class="btn-edit"
                                    data-id="<?php echo $data['id']; ?>"
                                    data-no_transaksi="<?php echo $data['no_transaksi']; ?>"
                                    data-tanggal="<?php echo $data['tanggal']; ?>"
                                    data-anggota="<?php echo $data['anggota']; ?>"
                                    data-simpanan_pokok="<?php echo $data['simpanan_pokok']; ?>"
                                    data-simpanan_wajib="<?php echo $data['simpanan_wajib']; ?>"
                                    data-simpanan_sukarela="<?php echo $data['simpanan_sukarela']; ?>">
                                    Edit
                                </button>
                                <button onclick="window.location.href='aksi_hapussimpanan.php?id=<?php echo $data['id']; ?>'">Hapus</button>

                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Simpanan -->
    <div class="modal" id="modalTambah">
        <div class="modal-content">
            <span class="close" id="closeModalTambah">&times;</span>
            <h2>Tambah Simpanan</h2>
            <form action="tambah_simpanan.php" method="POST">
                <div class="form-group">
                    <label for="no_transaksi">No. Transaksi</label>
                    <input type="text" id="no_transaksi" name="no_transaksi" required>
                </div>
                <div class="form-group">
                    <label for="tanggal">Tanggal</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label for="anggota">Nama Anggota</label>
                    <input type="text" id="anggota" name="anggota" required>
                </div>
                <div class="form-group">
                    <label for="simpanan_pokok">Simpanan Pokok</label>
                    <input type="number" id="simpanan_pokok" name="simpanan_pokok" required>
                </div>
                <div class="form-group">
                    <label for="simpanan_wajib">Simpanan Wajib</label>
                    <input type="number" id="simpanan_wajib" name="simpanan_wajib" required>
                </div>
                <div class="form-group">
                    <label for="simpanan_sukarela">Simpanan Sukarela</label>
                    <input type="number" id="simpanan_sukarela" name="simpanan_sukarela" required>
                </div>
                <button type="submit" class="btn">Simpan</button>
            </form>
        </div>
    </div>

    <!-- Modal Edit Simpanan -->
    <div class="modal" id="modalEdit">
        <div class="modal-content">
            <span class="close" id="closeModalEdit">&times;</span>
            <h2>Edit Simpanan</h2>
            <form action="aksi_editsimpanan.php" method="POST">
                <input type="hidden" name="id" id="edit-id">
                <div class="form-group">
                    <label for="edit-no_transaksi">No. Transaksi</label>
                    <input type="text" id="edit-no_transaksi" name="no_transaksi" required>
                </div>
                <div class="form-group">
                    <label for="edit-tanggal">Tanggal</label>
                    <input type="date" id="edit-tanggal" name="tanggal" required>
                </div>
                <div class="form-group">
                    <label for="edit-anggota">Anggota</label>
                    <input type="text" id="edit-anggota" name="anggota" required>
                </div>
                <div class="form-group">
                    <label for="edit-simpanan_pokok">S. Pokok</label>
                    <input type="text" id="edit-simpanan_pokok" name="simpanan_pokok" required>
                </div>
                <div class="form-group">
                    <label for="edit-simpanan_wajib">S. Wajib</label>
                    <input type="text" id="edit-simpanan_wajib" name="simpanan_wajib" required>
                </div>
                <div class="form-group">
                    <label for="edit-simpanan_sukarela">S. Sukarela</label>
                    <input type="text" id="edit-simpanan_sukarela" name="simpanan_sukarela" required>
                </div>
                <button type="submit" class="btn">Simpan</button>
            </form>
        </div>
    </div>

    <script>
        // JavaScript untuk Modal Tambah
        const btnTambah = document.getElementById('btnTambah');
        const modalTambah = document.getElementById('modalTambah');
        const closeModalTambah = document.getElementById('closeModalTambah');

        btnTambah.addEventListener('click', () => {
            modalTambah.style.display = 'flex';
        });

        closeModalTambah.addEventListener('click', () => {
            modalTambah.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if (e.target === modalTambah) {
                modalTambah.style.display = 'none';
            }
        });

        // JavaScript untuk Modal Edit
        const modalEdit = document.getElementById('modalEdit');
        const closeModalEdit = document.getElementById('closeModalEdit');

        document.querySelectorAll('.btn-edit').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                const data = e.target.dataset;

                // Isi data modal edit
                document.getElementById('edit-id').value = data.id;
                document.getElementById('edit-no_transaksi').value = data.no_transaksi;
                document.getElementById('edit-tanggal').value = data.tanggal;
                document.getElementById('edit-anggota').value = data.anggota;
                document.getElementById('edit-simpanan_pokok').value = data.simpanan_pokok;
                document.getElementById('edit-simpanan_wajib').value = data.simpanan_wajib;
                document.getElementById('edit-simpanan_sukarela').value = data.simpanan_sukarela;

                modalEdit.style.display = 'flex';
            });
        });

        closeModalEdit.addEventListener('click', () => {
            modalEdit.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if (e.target === modalEdit) {
                modalEdit.style.display = 'none';
            }
        });
    </script>
</body>

</html>