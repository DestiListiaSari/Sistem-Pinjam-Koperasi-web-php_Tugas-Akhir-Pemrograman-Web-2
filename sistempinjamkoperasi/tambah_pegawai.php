  <!-- Modal Popup -->
  <div id="pegawaiModal" class="modal">
      <div class="modal-content">
          <span class="close" id="closeModal">&times;</span>
          <h2>Tambah Pegawai</h2>
          <form action="process.php" method="POST" enctype="multipart/form-data">
              <div class="form-group">
                  <label for="name">Nama *</label>
                  <input type="text" id="name" name="name" required>
              </div>
              <div class="form-group">
                  <label for="gender">Jenis Kelamin *</label>
                  <select id="gender" name="gender" required>
                      <option value="">Pilih Jenis Kelamin</option>
                      <option value="Laki-laki">Laki-laki</option>
                      <option value="Perempuan">Perempuan</option>
                  </select>
              </div>
              <div class="form-group">
                  <label for="position">Jabatan</label>
                  <input type="text" id="position" name="position">
              </div>
              <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" id="email" name="email">
              </div>
              <div class="form-group">
                  <label for="phone">Hp</label>
                  <input type="text" id="phone" name="phone">
              </div>
              <div class="form-group">
                  <label for="birthplace">Tempat Lahir</label>
                  <input type="text" id="birthplace" name="birthplace">
              </div>
              <div class="form-group">
                  <label for="birthdate">Tanggal Lahir</label>
                  <input type="date" id="birthdate" name="birthdate">
              </div>
              <div class="form-group">
                  <label for="address">Alamat</label>
                  <textarea id="address" name="address"></textarea>
              </div>
              <div class="form-group">
                  <label for="photo">Foto</label>
                  <input type="file" id="photo" name="photo" accept="image/png, image/jpeg, image/gif">
              </div>

              <button type="submit">Simpan</button>
          </form>
      </div>
  </div>

  <div class="pegawai-list">
      <?php
        session_start();
        include 'db.php';
        if (!isset($_SESSION['username'])) {
            header("Location: index.php");
            exit();
        }

        $query = "SELECT * FROM pegawai";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) { ?>
          <div class="pegawai-card">
              <h3><i class="fas fa-user"></i> <?php echo $row['nama']; ?></h3>
              <img src="img/<?php echo $row['foto']; ?>" alt="Foto">
              <p><strong>Jenis Kelamin:</strong> <?php echo $row['jenis_kelamin']; ?></p>
              <p><strong>Jabatan:</strong> <?php echo $row['jabatan']; ?></p>
              <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
          </div>
      <?php } ?>
  </div>
  </div>

  <script>
      // Modal functionality
      const modal = document.getElementById("pegawaiModal");
      const openModalBtn = document.getElementById("openModal");
      const closeModalBtn = document.getElementById("closeModal");

      openModalBtn.onclick = function() {
          modal.style.display = "block";
      }

      closeModalBtn.onclick = function() {
          modal.style.display = "none";
      }

      window.onclick = function(event) {
          if (event.target == modal) {
              modal.style.display = "none";
          }
      }
  </script>