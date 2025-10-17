<?php
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

// --- Tambah Transaksi ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $id_pembeli = $_POST['id_pembeli'];
    $id_barang = $_POST['id_barang'];
    $jumlah = (int)$_POST['jumlah'];
    $tanggal = date('Y-m-d H:i:s');

    $barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT harga, stok FROM barang WHERE id_barang = '$id_barang'"));
    $stok = (int)$barang['stok'];

    if ($jumlah > $stok) {
        echo "<script>alert('❌ Stok barang tidak mencukupi! Stok tersisa: $stok');window.location='transaksi.php';</script>";
        exit;
    }

    $total_harga = $barang['harga'] * $jumlah;

    mysqli_query($koneksi, "INSERT INTO transaksi (id_pembeli, id_barang, jumlah, total_harga, tanggal)
                            VALUES ('$id_pembeli', '$id_barang', '$jumlah', '$total_harga', '$tanggal')");
    mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah WHERE id_barang = '$id_barang'");

    header('Location: transaksi.php');
    exit;
}

// --- Edit Transaksi ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit'])) {
    $id_transaksi = (int)$_POST['id_transaksi'];
    $id_barang_baru = $_POST['id_barang'];
    $jumlah_baru = (int)$_POST['jumlah'];

    $transaksi_lama = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_barang, jumlah FROM transaksi WHERE id_transaksi = $id_transaksi"));
    $id_barang_lama = $transaksi_lama['id_barang'];
    $jumlah_lama = $transaksi_lama['jumlah'];

    // Kembalikan stok lama
    mysqli_query($koneksi, "UPDATE barang SET stok = stok + $jumlah_lama WHERE id_barang = '$id_barang_lama'");

    // Ambil data barang baru
    $barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT harga, stok FROM barang WHERE id_barang = '$id_barang_baru'"));
    $stok_baru = (int)$barang['stok'];

    if ($jumlah_baru > $stok_baru) {
        echo "<script>alert('❌ Stok barang tidak mencukupi! Stok tersisa: $stok_baru');window.location='transaksi.php';</script>";
        exit;
    }

    $total_harga_baru = $barang['harga'] * $jumlah_baru;

    // Update transaksi
    mysqli_query($koneksi, "UPDATE transaksi SET id_barang='$id_barang_baru', jumlah='$jumlah_baru', total_harga='$total_harga_baru' WHERE id_transaksi='$id_transaksi'");

    // Kurangi stok baru
    mysqli_query($koneksi, "UPDATE barang SET stok = stok - $jumlah_baru WHERE id_barang = '$id_barang_baru'");

    header('Location: transaksi.php');
    exit;
}

// --- Hapus Transaksi ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    $id = (int)$_POST['id_transaksi'];
    $dataTransaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT id_barang, jumlah FROM transaksi WHERE id_transaksi = $id"));
    $id_barang = $dataTransaksi['id_barang'];
    $jumlah = $dataTransaksi['jumlah'];

    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi = $id");
    mysqli_query($koneksi, "UPDATE barang SET stok = stok + $jumlah WHERE id_barang = '$id_barang'");

    header('Location: transaksi.php');
    exit;
}

// Dropdown data
$barangList = mysqli_query($koneksi, "SELECT * FROM barang");
$pembeliList = mysqli_query($koneksi, "SELECT * FROM pembeli");

// Pencarian
$cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$filter = $cari ? "WHERE p.nama_pembeli LIKE '%$cari%'" : '';

$query = mysqli_query($koneksi, "
    SELECT t.*, b.nama_barang, p.nama_pembeli 
    FROM transaksi t
    JOIN barang b ON t.id_barang = b.id_barang
    JOIN pembeli p ON t.id_pembeli = p.id_pembeli
    $filter
    ORDER BY t.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Data Transaksi - Toko Kinthana</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background-color: #fff9db; font-family: 'Poppins', sans-serif; }
    .container { max-width: 900px; margin-top: 40px; }
    .card { border-radius: 15px; box-shadow: 0 8px 20px rgb(0 0 0 / 0.1); background-color: #fffde7; }
    .btn-success { border-radius: 50px; background-color: #fbc02d; border: none; color: #333; transition: 0.3s; }
    .btn-success:hover { background-color: #f9a825; color: #fff; }
    .btn-danger { border-radius: 50px; background-color: #f44336; border: none; transition: 0.3s; }
    .btn-danger:hover { background-color: #c62828; }
    .btn-secondary { border-radius: 50px; background-color: #fbc02d; border: none; color: #333; }
    .btn-secondary:hover { background-color: #f9a825; color: #fff; }
    .table thead th { background-color: #fbc02d; color: #333; font-weight: 600; }
    .table tbody tr:hover { background-color: #fff176; }
    .form-control, .form-select, .btn { border-radius: 50px; }
    .modal-header { background-color: #fbc02d; color: #333; font-weight: 600; }
    .modal-footer .btn { min-width: 100px; border-radius: 50px; }
    .modal-header.bg-danger { background-color: #f44336 !important; color: white; }
  </style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark"><i class="bi bi-receipt-cutoff"></i> Data Transaksi</h3>
    <button class="btn btn-success px-4 py-2" data-bs-toggle="modal" data-bs-target="#tambahModal">
      <i class="bi bi-plus-circle"></i> Tambah Transaksi
    </button>
  </div>

  <form method="GET" class="d-flex mb-4">
    <input type="text" name="cari" class="form-control me-3 search-bar" placeholder="Cari nama pembeli..." value="<?= htmlspecialchars($cari) ?>" />
    <button class="btn btn-success px-4" type="submit"><i class="bi bi-search"></i> Cari</button>
  </form>

  <div class="card p-4">
    <div class="table-responsive">
      <table class="table table-bordered table-striped text-center align-middle mb-0">
        <thead>
          <tr>
            <th>ID Transaksi</th>
            <th>Tanggal & Jam</th>
            <th>Nama Pembeli</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
          ?>
              <tr>
                <td><?= $row['id_transaksi'] ?></td>
                <td><?= date('d-m-Y H:i:s', strtotime($row['tanggal'])) ?></td>
                <td><?= strtoupper(htmlspecialchars($row['nama_pembeli'])) ?></td>
                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                <td><?= $row['jumlah'] ?></td>
                <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                <td>
                  <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#editModal"
                    data-id="<?= $row['id_transaksi'] ?>"
                    data-idbarang="<?= $row['id_barang'] ?>"
                    data-jumlah="<?= $row['jumlah'] ?>"
                    title="Edit">
                    <i class="bi bi-pencil-square"></i>
                  </button>
                  <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal"
                    data-id="<?= $row['id_transaksi'] ?>"
                    data-pembeli="<?= strtoupper(htmlspecialchars($row['nama_pembeli'], ENT_QUOTES)) ?>"
                    data-barang="<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES) ?>">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
          <?php
            }
          } else {
            echo '<tr><td colspan="7" class="text-muted">Belum ada transaksi</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>

    <div class="text-start mt-4">
      <a href="index.php" class="btn btn-secondary px-4"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="tambah" value="1">
        <div class="modal-header"><h5 class="modal-title">Tambah Transaksi</h5></div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Pembeli</label>
            <select name="id_pembeli" class="form-select" required>
              <option value="">Pilih Pembeli</option>
              <?php mysqli_data_seek($pembeliList, 0);
              while ($p = mysqli_fetch_assoc($pembeliList))
                echo "<option value='{$p['id_pembeli']}'>[{$p['id_pembeli']}] " . htmlspecialchars($p['nama_pembeli']) . "</option>";
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label>Barang</label>
            <select name="id_barang" class="form-select" required>
              <option value="">Pilih Barang</option>
              <?php mysqli_data_seek($barangList, 0);
              while ($b = mysqli_fetch_assoc($barangList))
                echo "<option value='{$b['id_barang']}'>[{$b['id_barang']}] " . htmlspecialchars($b['nama_barang']) . " - Stok: {$b['stok']} - Rp" . number_format($b['harga'], 0, ',', '.') . "</option>";
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" min="1" required>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-success" type="submit">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <input type="hidden" name="edit" value="1">
        <input type="hidden" name="id_transaksi" id="edit_id">
        <div class="modal-header"><h5 class="modal-title">Edit Transaksi</h5></div>
        <div class="modal-body">
          <div class="mb-3">
            <label>Barang</label>
            <select name="id_barang" id="edit_barang" class="form-select" required>
              <option value="">Pilih Barang</option>
              <?php mysqli_data_seek($barangList, 0);
              while ($b = mysqli_fetch_assoc($barangList))
                echo "<option value='{$b['id_barang']}'>[{$b['id_barang']}] " . htmlspecialchars($b['nama_barang']) . " - Stok: {$b['stok']} - Rp" . number_format($b['harga'], 0, ',', '.') . "</option>";
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" id="edit_jumlah" class="form-control" min="1" required>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-success" type="submit">Simpan</button>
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
        <input type="hidden" name="id_transaksi" id="hapus_id">
        <div class="modal-header bg-danger text-white"><h5>Hapus Transaksi</h5></div>
        <div class="modal-body">
          <p>Yakin ingin menghapus transaksi pembeli <strong id="hapus_pembeli"></strong> dengan barang <strong id="hapus_barang"></strong>?</p>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger" type="submit">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
var editModal = document.getElementById('editModal');
editModal.addEventListener('show.bs.modal', function (event) {
  var button = event.relatedTarget;
  document.getElementById('edit_id').value = button.getAttribute('data-id');
  document.getElementById('edit_barang').value = button.getAttribute('data-idbarang');
  document.getElementById('edit_jumlah').value = button.getAttribute('data-jumlah');
});

var hapusModal = document.getElementById('hapusModal');
hapusModal.addEventListener('show.bs.modal', function (event) {
  var button = event.relatedTarget;
  document.getElementById('hapus_id').value = button.getAttribute('data-id');
  document.getElementById('hapus_pembeli').textContent = button.getAttribute('data-pembeli');
  document.getElementById('hapus_barang').textContent = button.getAttribute('data-barang');
});
</script>

</body>
</html>
