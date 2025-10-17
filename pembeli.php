<?php
include 'koneksi.php';

// Tidak perlu lagi input manual id_pembeli, karena sudah AUTO_INCREMENT
$error = '';

// Tambah data pembeli
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $nama = ucwords(mysqli_real_escape_string($koneksi, $_POST['nama_pembeli']));
    $alamat = ucwords(mysqli_real_escape_string($koneksi, $_POST['alamat']));
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    mysqli_query($koneksi, "INSERT INTO pembeli (nama_pembeli, alamat, no_hp) VALUES ('$nama', '$alamat', '$no_hp')");
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Edit data pembeli
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = (int)$_POST['id_pembeli'];
    $nama = ucwords(mysqli_real_escape_string($koneksi, $_POST['nama_pembeli']));
    $alamat = ucwords(mysqli_real_escape_string($koneksi, $_POST['alamat']));
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

    mysqli_query($koneksi, "UPDATE pembeli SET nama_pembeli='$nama', alamat='$alamat', no_hp='$no_hp' WHERE id_pembeli=$id");
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Hapus data pembeli
if (isset($_POST['hapus'])) {
    $id = (int)$_POST['id_pembeli'];
    mysqli_query($koneksi, "DELETE FROM pembeli WHERE id_pembeli=$id");
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Ambil data pembeli sesuai keyword pencarian (ASC agar id urut dari kecil ke besar)
$keyword = isset($_GET['cari']) ? $_GET['cari'] : '';
$query = "SELECT * FROM pembeli WHERE nama_pembeli LIKE '%$keyword%' ORDER BY id_pembeli DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Data Pembeli - Toko Kinthana</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<style>
  body { background: #e9f5ef; font-family: 'Poppins', sans-serif; }
  .card { border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
  .btn-success, .btn-secondary, .btn-warning, .btn-danger { border-radius: 50px; transition: all 0.3s ease; }
  .btn-success:hover { background-color: #0a8f4a; }
  .btn-secondary:hover { background-color: #5a6268; }
  .table thead th { background-color: #2d7a4e; color: #fff; letter-spacing: 1px; }
  .table tbody tr:hover { background-color: #d1e7dd; }
  .form-control, .btn { border-radius: 50px; }
  .search-bar { max-width: 350px; }
  .modal-header { background-color: #2d7a4e; color: #fff; border-top-left-radius: 15px; border-top-right-radius: 15px; }
  .modal-footer .btn { min-width: 100px; }
</style>
</head>
<body>
<div class="container mt-5">

  <!-- Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-success"><i class="bi bi-people-fill"></i> Data Pembeli</h3>
    <button type="button" class="btn btn-success px-4 py-2" data-bs-toggle="modal" data-bs-target="#tambahModal">
      <i class="bi bi-plus-circle"></i> Tambah Pembeli
    </button>
  </div>

  <!-- Form pencarian -->
  <form method="GET" class="d-flex mb-4">
    <input type="text" name="cari" class="form-control me-3 search-bar" placeholder="Cari nama pembeli..." value="<?= htmlspecialchars($keyword) ?>" />
    <button class="btn btn-success px-4"><i class="bi bi-search"></i> Cari</button>
  </form>

  <!-- Tabel Data -->
  <div class="card shadow-sm">
    <div class="card-body p-4">
      <table class="table table-bordered table-striped text-center align-middle mb-0">
        <thead>
          <tr>
            <th>ID Pembeli</th>
            <th>Nama Pembeli</th>
            <th>Alamat</th>
            <th>No. Telepon</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= $row['id_pembeli'] ?></td>
                <td><?= strtoupper($row['nama_pembeli']) ?></td>
                <td><?= $row['alamat'] ?></td>
                <td><?= $row['no_hp'] ?></td>
                <td>
                  <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal"
                    data-id="<?= $row['id_pembeli'] ?>"
                    data-nama="<?= htmlspecialchars($row['nama_pembeli'], ENT_QUOTES) ?>"
                    data-alamat="<?= htmlspecialchars($row['alamat'], ENT_QUOTES) ?>"
                    data-nohp="<?= htmlspecialchars($row['no_hp'], ENT_QUOTES) ?>">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal"
                    data-id="<?= $row['id_pembeli'] ?>"
                    data-nama="<?= htmlspecialchars($row['nama_pembeli'], ENT_QUOTES) ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-muted">Tidak ada data pembeli.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>

      <div class="mt-4 text-start">
        <a href="index.php" class="btn btn-secondary px-4"><i class="bi bi-arrow-left"></i> Kembali</a>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Pembeli -->
  <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" autocomplete="off">
          <input type="hidden" name="tambah" value="1" />
          <div class="modal-header">
            <h5 class="modal-title" id="tambahModalLabel">Tambah Pembeli</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
              <input type="text" class="form-control" id="nama_pembeli" name="nama_pembeli" required />
            </div>
            <div class="mb-3">
              <label for="alamat" class="form-label">Alamat</label>
              <input type="text" class="form-control" id="alamat" name="alamat" required />
            </div>
            <div class="mb-3">
              <label for="no_hp" class="form-label">No. Telepon</label>
              <input type="text" class="form-control" id="no_hp" name="no_hp" required />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success px-4">Tambah</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Edit -->
  <div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST" autocomplete="off">
          <input type="hidden" name="edit" value="1" />
          <div class="modal-header">
            <h5 class="modal-title">Edit Pembeli</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="edit-id" name="id_pembeli">
            <div class="mb-3">
              <label for="edit-nama_pembeli" class="form-label">Nama Pembeli</label>
              <input type="text" class="form-control" id="edit-nama_pembeli" name="nama_pembeli" required />
            </div>
            <div class="mb-3">
              <label for="edit-alamat" class="form-label">Alamat</label>
              <input type="text" class="form-control" id="edit-alamat" name="alamat" required />
            </div>
            <div class="mb-3">
              <label for="edit-no_hp" class="form-label">No. Telepon</label>
              <input type="text" class="form-control" id="edit-no_hp" name="no_hp" required />
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning text-white">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal Hapus -->
  <div class="modal fade" id="hapusModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="POST">
          <input type="hidden" name="hapus" value="1">
          <div class="modal-header">
            <h5 class="modal-title text-danger">Hapus Pembeli</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center">
            <p>Yakin ingin menghapus <strong id="hapus-nama"></strong>?</p>
            <input type="hidden" id="hapus-id" name="id_pembeli">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Hapus</button>
          </div>
        </form>
      </div>
    </div>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  var editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('edit-id').value = button.getAttribute('data-id');
    document.getElementById('edit-nama_pembeli').value = button.getAttribute('data-nama');
    document.getElementById('edit-alamat').value = button.getAttribute('data-alamat');
    document.getElementById('edit-no_hp').value = button.getAttribute('data-nohp');
  });

  var hapusModal = document.getElementById('hapusModal');
  hapusModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('hapus-id').value = button.getAttribute('data-id');
    document.getElementById('hapus-nama').textContent = button.getAttribute('data-nama');
  });
</script>
</body>
</html>
