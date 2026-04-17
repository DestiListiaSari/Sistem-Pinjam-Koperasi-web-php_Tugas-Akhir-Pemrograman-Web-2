<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$query = "SELECT * FROM pegawai";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pegawai</title>
    <link rel="stylesheet" href="pegawai.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <h2>KOPERASI</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li class="active"><a href="pegawai.php"><i class="fas fa-users"></i> Pegawai</a></li>
            <li><a href="anggota.php"><i class="fas fa-user-friends"></i> Anggota</a></li>
            <li><a href="simpanan.php"><i class="fas fa-piggy-bank"></i> Simpanan</a></li>
            <li><a href="pinjaman.php"><i class="fas fa-hand-holding-usd"></i> Pinjaman</a></li>
            <li><a href="angsuran.php"><i class="fas fa-money-check-alt"></i> Angsuran</a></li>
            <li><a href="#"><i class="fas fa-file-alt"></i> Laporan</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Setting</a></li>
        </ul>
        <div class="logout">
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
        <div class="copyright">
            &copy; 2025 Koperasi Simpan Pinjam
        </div>
    </div>

    <div class="content">
        <div class="header">
            <h1>Pegawai</h1>
            <button id="openModal" class="btn-tambah"><i class="fas fa-plus"></i> Tambah Pegawai</button>
            <input type="text" placeholder="Cari" class="cari">
            <button class="btn-cari">Cari</button>
        </div>

        <div class="pegawai-list">
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="pegawai-card">
                    <h3><i class="fas fa-user"></i> <?php echo $row['nama']; ?></h3>
                    <img src="img/<?php echo $row['foto']; ?>" alt="Foto">
                    <p><strong>Jenis Kelamin:</strong> <?php echo $row['jenis_kelamin']; ?></p>
                    <p><strong>Jabatan:</strong> <?php echo $row['jabatan']; ?></p>
                    <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
                    <div class="actions">
                        <!-- Edit Button -->
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['id']; ?>">Edit</button>

                        <!-- Hapus Button -->
                        <a href="aksi_hapuspegawai.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </div>
                </div>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel<?php echo $row['id']; ?>">Edit Data Pegawai</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="aksi_editpegawai.php" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <div class="form-group">
                                        <label for="nama">Nama</label>
                                        <input type="text" id="nama" name="nama" value="<?php echo $row['nama']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="jenis_kelamin">Jenis Kelamin *</label>
                                        <select id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="Laki-laki" <?php echo $row['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                            <option value="Perempuan" <?php echo $row['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatan">Jabatan</label>
                                        <input type="text" id="jabatan" name="jabatan" value="<?php echo $row['jabatan']; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" id="email" name="email" value="<?php echo $row['email']; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="foto">Foto</label>
                                        <input type="file" id="foto" name="foto" accept="image/png, image/jpeg">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Modal Popup -->
    <div id="pegawaiModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Tambah Pegawai</h2>
            <form action="proses.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama">Nama </label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="jabatan">Jabatan</label>
                    <input type="text" id="jabatan" name="jabatan">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>
                <div class="form-group">
                    <label for="hp">Hp</label>
                    <input type="text" id="hp" name="hp">
                </div>
                <div class="form-group">
                    <label for="tempat_lahir">Tempat Lahir</label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir">
                </div>
                <div class="form-group">
                    <label for="tgl_lahir">Tanggal Lahir</label>
                    <input type="date" id="tgl_lahir" name="tgl_lahir">
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat"></textarea>
                </div>
                <div class="form-group">
                    <label for="foto">Foto</label>
                    <input type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/gif">
                </div>
                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Menampilkan modal saat klik tombol Tambah Pegawai
        const modal = document.getElementById("pegawaiModal");
        const openModalBtn = document.getElementById("openModal");
        const closeModalBtn = document.getElementById("closeModal");

        openModalBtn.onclick = function() {
            modal.style.display = "block";
        }

        closeModalBtn.onclick = function() {
            modal.style.display = "none";
        }

        // Menutup modal jika klik di luar modal
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>

</html>