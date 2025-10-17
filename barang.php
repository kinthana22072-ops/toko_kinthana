<?php 
include 'koneksi.php';

// 🧩 Fungsi untuk generate ID otomatis: 001, 002, 003, dst
function generateID($koneksi) {
    $query = mysqli_query($koneksi, "SELECT id_barang FROM barang ORDER BY id_barang DESC LIMIT 1");
    $data = mysqli_fetch_assoc($query);
    if ($data) {
        $lastID = (int)$data['id_barang']; // ambil angka terakhir
        $newID = str_pad($lastID + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $newID = '1';
    }
    return $newID;
}

// 🟩 Proses tambah barang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $id    = generateID($koneksi);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];

    $query = "INSERT INTO barang (id_barang, nama_barang, harga, stok) VALUES ('$id', '$nama', '$harga', '$stok')";
    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        die("Gagal menambahkan barang: " . mysqli_error($koneksi));
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// 🟨 Proses edit barang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id = $_POST['id_barang'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    mysqli_query($koneksi, "UPDATE barang SET nama_barang='$nama', harga='$harga', stok='$stok' WHERE id_barang='$id'");
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// 🟥 Proses hapus barang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $id = $_POST['id_barang'];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// 🔍 Query data barang dengan pencarian (URUT DARI 1 KE ATAS)
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$query = "SELECT * FROM barang WHERE nama_barang LIKE '%$keyword%' ORDER BY id_barang DESC";
$result = mysqli_query($koneksi, $query);

// 🔢 Generate ID baru untuk form tambah
$idBaru = generateID($koneksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Data Barang - Toko Kinthana</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background: #e9f5ff;
      font-family: 'Poppins', sans-serif;
    }
    .container {
      margin-top: 40px;
      max-width: 900px;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      background-color: #f0f8ff;
    }
    .btn-success, .btn-warning, .btn-danger, .btn-secondary {
      border-radius: 50px;
      transition: all 0.3s ease;
    }
    .btn-success {
      background-color: #0d6efd;
      color: white;
    }
    .btn-success:hover {
      background-color: #0b5ed7;
    }
    .btn-warning {
      background-color: #0dcaf0;
      color: #000;
    }
    .btn-warning:hover {
      background-color: #3bc9ff;
      color: #000;
    }
    .btn-danger:hover {
      background-color: #a71d2a;
      color: #fff;
    }
    .table thead th {
      background-color: #0d6efd;
      color: white;
      letter-spacing: 1px;
    }
    .table tbody tr:hover {
      background-color: #cfe2ff;
    }
    .form-control, .btn {
      border-radius: 50px;
    }
    .search-bar {
      max-width: 350px;
    }
    .modal-header {
      background-color: #0d6efd;
      color: white;
      border-top-left-radius: 15px;
      border-top-right-radius: 15px;
    }
  </style>
</head>
<body>

<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-primary"><i class="bi bi-box-seam"></i> Data Barang</h3>
    <button type="button" class="btn btn-success px-4 py-2" data-bs-toggle="modal" data-bs-target="#tambahModal">
      <i class="bi bi-plus-circle"></i> Tambah Barang
    </button>
  </div>

  <!-- Form Pencarian -->
  <form method="GET" class="d-flex mb-4">
    <input type="text" name="cari" class="form-control me-3 search-bar" placeholder="Cari nama barang..." value="<?= htmlspecialchars($keyword) ?>" />
    <button class="btn btn-success px-4"><i class="bi bi-search"></i> Cari</button>
  </form>

  <!-- Tabel Data -->
  <div class="card shadow-sm">
    <div class="card-body p-4">
      <table class="table table-bordered table-striped text-center align-middle mb-0">
        <thead>
          <tr>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              ?>
              <tr>
                <td><?= $row['id_barang'] ?></td>
                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                <td><?= $row['stok'] ?></td>
                <td>
                  <button class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editModal"
                    data-id="<?= $row['id_barang'] ?>"
                    data-nama="<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES) ?>"
                    data-harga="<?= $row['harga'] ?>"
                    data-stok="<?= $row['stok'] ?>">
                    <i class="bi bi-pencil"></i>
                  </button>
                  <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal"
                    data-id="<?= $row['id_barang'] ?>"
                    data-nama="<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES) ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
              <?php
            }
          } else {
            echo "<tr><td colspan='5' class='text-muted'>Tidak ada data barang.</td></tr>";
          }
          ?>
        </tbody>
      </table>

      <div class="mt-4 text-start">
        <a href="index.php" class="btn btn-secondary px-4">
          <i class="bi bi-arrow-left"></i> Kembali
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Barang -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" autocomplete="off">
        <input type="hidden" name="tambah" value="1" />
        <div class="modal-header">
          <h5 class="modal-title" id="tambahModalLabel">Tambah Barang</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="id_barang" class="form-label">ID Barang (Otomatis)</label>
            <input type="text" class="form-control" id="id_barang" value="<?= $idBaru ?>" readonly />
          </div>
          <div class="mb-3">
            <label for="nama_barang" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="nama_barang" name="nama_barang" required />
          </div>
          <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="harga" name="harga" required min="0" />
          </div>
          <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="stok" name="stok" required min="0" />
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

<!-- Modal Edit Barang -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" autocomplete="off">
        <input type="hidden" name="edit" value="1" />
        <input type="hidden" name="id_barang" id="edit_id" />
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Barang</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="edit_nama_barang" class="form-label">Nama Barang</label>
            <input type="text" class="form-control" id="edit_nama_barang" name="nama_barang" required />
          </div>
          <div class="mb-3">
            <label for="edit_harga" class="form-label">Harga</label>
            <input type="number" class="form-control" id="edit_harga" name="harga" required min="0" />
          </div>
          <div class="mb-3">
            <label for="edit_stok" class="form-label">Stok</label>
            <input type="number" class="form-control" id="edit_stok" name="stok" required min="0" />
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Hapus Barang -->
<div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" autocomplete="off">
        <input type="hidden" name="hapus" value="1" />
        <input type="hidden" name="id_barang" id="hapus_id" />
        <div class="modal-header">
          <h5 class="modal-title" id="hapusModalLabel">Konfirmasi Hapus</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Apakah Anda yakin ingin menghapus barang <strong id="hapus_nama"></strong>?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger px-4">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Modal Edit
  var editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('edit_id').value = button.getAttribute('data-id');
    document.getElementById('edit_nama_barang').value = button.getAttribute('data-nama');
    document.getElementById('edit_harga').value = button.getAttribute('data-harga');
    document.getElementById('edit_stok').value = button.getAttribute('data-stok');
  });

  // Modal Hapus
  var hapusModal = document.getElementById('hapusModal');
  hapusModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    document.getElementById('hapus_id').value = button.getAttribute('data-id');
    document.getElementById('hapus_nama').textContent = button.getAttribute('data-nama');
  });
</script>

</body>
</html>
