<?php
// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "koperasi1");

// Periksa koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Query untuk mengambil data anggota
$sql = "SELECT * FROM anggota";
$result = mysqli_query($conn, $sql);

// Periksa apakah query berhasil
if (!$result) {
    die("Terjadi kesalahan pada query: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Simpan Pinjam</title>
    <link rel="stylesheet" href="anggota.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>KOPERASI</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="pegawai.php"><i class="fas fa-users"></i> Pegawai</a></li>
            <li class="active"><a href="anggota.php"><i class="fas fa-user-friends"></i> Anggota</a></li>
            <li><a href="simpanan.php"><i class="fas fa-piggy-bank"></i> Simpanan</a></li>
            <li><a href="pinjaman.php"><i class="fas fa-hand-holding-usd"></i> Pinjaman</a></li>
            <li><a href="angsuran.php"><i class="fas fa-money-check-alt"></i> Angsuran</a></li>
            <li><a href="#"><i class="fas fa-file-alt"></i> Laporan</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Setting</a></li>
        </ul>
        <div class="logout">
            <a href="#"><i class="fa fa-sign-out"></i> Logout</a>
        </div>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <div class="header">
            <h2>ANGGOTA</h2>
            <button class="btn-open-modal" id="openModal">+ Tambah Anggota</button>
        </div>

        <div class="search-bar">
            <input type="text" placeholder="Cari Anggota..." class="cari">
            <button class="btn-cari">Cari</button>
        </div>

        <div class="anggota-list">
            <?php if (mysqli_num_rows($result) > 0) : ?>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <div class="anggota-card">
                        <h3><?= $row['id_anggota'] ?> - <?= $row['nama'] ?></h3>
                        <p>Jenis Kelamin: <?= $row['jenis_kelamin'] ?></p>
                        <p>TTL: <?= $row['tempat_lahir'] ?>, <?= $row['tanggal_lahir'] ?></p>
                        <p>Status Hubungan: <?= $row['status_hubungan'] ?></p>
                        <p>Telepon: <?= $row['telepon'] ?></p>
                        <p>HP: <?= $row['hp'] ?></p>
                        <div class="card-actions">
                            <a href="edit_anggota.php?id=<?= $row['id_anggota'] ?>" class="btn-edit">Edit</a>
                            <a href="aksi_hapusanggota.php?id=<?= $row['id_anggota'] ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus anggota ini?')">Hapus</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else : ?>
                <p>Tidak ada anggota yang ditemukan.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tombol untuk membuka modal -->
    <!--<button id="openModal" class="btn-open-modal">Tambah Anggota</button> -->

    <!-- Modal -->
    <div class="modal" id="modalForm">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h1 class="form-title">TAMBAH ANGGOTA</h1>
            <form action="aksi_tambahanggota.php" method="POST" class="form">
                <!-- Data Pribadi Section -->
                <div class="form-container">
                    <div class="form-section">
                        <h2>Data Pribadi</h2>
                        <div class="form-group">
                            <label for="no_anggota">No. Anggota *</label>
                            <input type="text" id="no_anggota" name="no_anggota" placeholder="xxxxx" required>
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama *</label>
                            <input type="text" id="nama" name="nama" placeholder="Nama Lengkap" required>
                        </div>
                        <div class="form-group">
                            <label for="jenis_kelamin">Jenis Kelamin *</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tempat_lahir">Tempat Lahir *</label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" placeholder="Tempat Lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir *</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>
                        <div class="form-group">
                            <label for="status_hubungan">Status Hubungan *</label>
                            <select id="status_hubungan" name="status_hubungan" required>
                                <option value="">Pilih</option>
                                <option value="Laki-laki">Sendiri</option>
                                <option value="Perempuan">Menikah</option>
                            </select>
                            <div class="form-group">
                                <label for="nama_pasangan">Nama Pasangan *</label>
                                <input type="text" id="nama_pasangan" name="nama_pasangan" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_ahli_waris">Nama Ahli Waris *</label>
                                <input type="text" id="nama_ahli_waris" name="nama_ahli_waris" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="form-group">
                                <label for="alamat_ktp">Alamat KTP *</label>
                                <textarea id="alamat_ktp" name="alamat_ktp" placeholder="Alamat Lengkap" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="alamat_saat_ini">Alamat Saat Ini *</label>
                                <textarea id="alamat_saat_ini" name="alamat_saat_ini" placeholder="Alamat Lengkap" required></textarea>
                            </div>
                            <div class="form-group">
                                <label for="telepon">No. Telepon *</label>
                                <input type="number" id="telepon" name="telepon" placeholder="xxxxx" required>
                            </div>
                            <div class="form-group">
                                <label for="hp">No. Handphone *</label>
                                <input type="text" id="hp" name="hp" placeholder="xxxxx" required>
                            </div>
                            <div class="form-group">
                                <label for="nama_perusahaan">Nama Perusahaan *</label>
                                <input type="text" id="nama_perusahaan" name="nama_perusahaan" placeholder="xxxxx" required>
                            </div>
                            <div class="form-group">
                                <label for="tanggal_gabung">Tanggal Gabung *</label>
                                <input type="date" id="tanggal_gabung" name="tanggal_gabung" placeholder="xxxxx" required>
                            </div>
                            <div class="form-group">
                                <label for="jabatan">Jabatan *</label>
                                <input type="text" id="jabatan" name="jabatan" placeholder="xxxxx" required>
                            </div>
                        </div>

                        <!-- Simpanan Section -->
                        <div class="form-section">
                            <h2>Simpanan</h2>
                            <div class="form-group">
                                <label for="tanggal_bergabung">Tanggal Efektif *</label>
                                <input type="date" id="tanggal_bergabung" name="tanggal_bergabung" required>
                            </div>
                            <div class="form-group">
                                <label for="simpanan_pokok">Pokok *</label>
                                <input type="number" id="simpanan_pokok" name="simpanan_pokok" placeholder="0.00" required>
                            </div>
                            <div class="form-group">
                                <label for="simpanan_wajib">Wajib *</label>
                                <input type="number" id="simpanan_wajib" name="simpanan_wajib" placeholder="0.00" required>
                            </div>
                            <div class="form-group">
                                <label for="simpanan_sukarela">Sukarela *</label>
                                <input type="number" id="simpanan_sukarela" name="simpanan_sukarela" placeholder="0.00" required>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Simpan</button>
                            <button type="reset" class="btn-reset">Reset</button>
                        </div>
            </form>
        </div>
    </div>

    <!-- JavaScript -->
    <script>
        const modal = document.getElementById("modalForm");
        const openModalBtn = document.getElementById("openModal");
        const closeModalBtn = document.getElementById("closeModal");

        // Buka modal
        openModalBtn.onclick = function() {
            modal.style.display = "flex";
            const modalContent = document.querySelector(".modal-content");
            modalContent.style.top = "150px"; // Modal akan bergeser 150px dari atas
        };

        // Tutup modal
        closeModalBtn.onclick = function() {
            modal.style.display = "none";
        };

        // Tutup modal jika klik di luar modal
        window.onclick = function(event) {
            if (event.target === modal) {
                modal.style.display = "none";
            }
        };
    </script>
</body>

</html>