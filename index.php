<?php
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

// --- Statistik ---
// Total transaksi & total pendapatan
$total_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM transaksi"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(total_harga) AS total FROM transaksi"))['total'] ?? 0;

// --- Barang Terlaris ---
$query_total_barang = "
SELECT b.nama_barang, SUM(t.jumlah) AS total_jumlah
FROM transaksi t
JOIN barang b ON t.id_barang = b.id_barang
GROUP BY t.id_barang
";
$result_barang = mysqli_query($koneksi, $query_total_barang);

// Cari jumlah maksimum terlebih dahulu
$max_jumlah = 0;
$data_barang = [];
while ($row = mysqli_fetch_assoc($result_barang)) {
    $data_barang[] = $row;
    if ($row['total_jumlah'] > $max_jumlah) {
        $max_jumlah = $row['total_jumlah'];
    }
}

// Urutkan barang berdasarkan total_jumlah dari besar ke kecil
usort($data_barang, function($a, $b) {
    return $b['total_jumlah'] - $a['total_jumlah'];
});

// Ambil 3 barang terlaris teratas
$top_terlaris = array_slice($data_barang, 0, 3);

// Ambil nama barang terlaris dan gabungkan jadi string
$barang_terlaris_arr = array_map(function($item) {
    return $item['nama_barang'];
}, $top_terlaris);

$barang_terlaris = !empty($barang_terlaris_arr) ? implode(', ', $barang_terlaris_arr) : '-';

// --- Filter & Pencarian ---
$tanggal = $_GET['tanggal'] ?? '';
$nama_pembeli = $_GET['nama_pembeli'] ?? '';

$query_transaksi = "
SELECT t.*, p.nama_pembeli, b.nama_barang 
FROM transaksi t
JOIN pembeli p ON t.id_pembeli = p.id_pembeli
JOIN barang b ON t.id_barang = b.id_barang
WHERE 1=1
";

if (!empty($tanggal)) {
  $query_transaksi .= " AND DATE(t.tanggal) = '$tanggal'";
}

if (!empty($nama_pembeli)) {
  $query_transaksi .= " AND p.nama_pembeli LIKE '%$nama_pembeli%'";
}

$query_transaksi .= " ORDER BY t.id_transaksi DESC";
$hasil_transaksi = mysqli_query($koneksi, $query_transaksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Toko Kinthana - Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  <style>
    body {
      background-color: #f8f9fa;
      font-family: "Poppins", sans-serif;
    }
    .hero {
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                  url('https://ratu.ai/wp-content/uploads/2024/01/nama-toko-alat-tulis-2.jpg') center/cover;
      color: white;
      padding: 100px 0;
      text-align: center;
      border-radius: 15px;
      margin-bottom: 40px;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .feature-card {
      transition: transform 0.2s ease-in-out;
    }
    .feature-card:hover {
      transform: scale(1.05);
    }
    footer {
      margin-top: 50px;
      padding: 20px;
      text-align: center;
      color: #777;
      font-size: 0.9rem;
    }
    @media print {
      body * {
        visibility: hidden;
      }
      #laporan,
      #laporan * {
        visibility: visible;
      }
      #laporan {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
      }
    }

    /* WARNA PINK UNTUK TOMBOL TAMPILKAN */
    .btn-pink {
      background-color: #e83e8c; /* pink agak cerah */
      color: white;
      border: none;
      transition: background-color 0.3s ease;
      border-radius: 8px;
      padding: 10px 18px;
      font-weight: 600;
      font-size: 1rem;
      box-shadow: 0 4px 12px rgb(232 62 140 / 0.3);
    }
    .btn-pink:hover {
      background-color: #d6336c; /* lebih gelap saat hover */
      color: white;
      box-shadow: 0 6px 18px rgb(214 51 108 / 0.6);
    }

    /* WARNA PINK UNTUK HEADER TABEL */
    .table-pink {
      border-collapse: separate !important;
      border-spacing: 0 0.5rem !important;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgb(232 62 140 / 0.15);
    }

    .table-pink thead tr {
      background-color: #e83e8c;
      color: #fff;
      font-weight: 600;
      font-size: 1rem;
      border-radius: 12px;
    }

    .table-pink thead th {
      border: none !important;
      padding: 12px 15px;
      text-align: center;
    }

    /* TABEL TEKS TENGAH */
    .table-pink tbody tr {
      background-color: #fff;
      box-shadow: 0 2px 5px rgb(232 62 140 / 0.1);
      transition: background-color 0.25s ease;
      cursor: default;
      border-radius: 8px;
    }

    .table-pink tbody tr:hover {
      background-color: #ffe0eb;
    }

    .table-pink tbody td {
      border: none !important;
      padding: 12px 15px;
      font-size: 0.9rem;
      vertical-align: middle;
      text-align: center;
    }

    /* Form filter */
    form .form-label {
      font-weight: 600;
      color: #4a2c41;
    }

    form input[type="text"],
    form input[type="date"] {
      border-radius: 8px;
      border: 1.5px solid #e83e8c;
      padding: 8px 12px;
      transition: border-color 0.3s ease;
    }

    form input[type="text"]:focus,
    form input[type="date"]:focus {
      border-color: #d6336c;
      outline: none;
      box-shadow: 0 0 6px #d6336c66;
    }

    /* Tombol Cetak */
    .btn-outline-secondary {
      border-radius: 8px;
      padding: 10px 18px;
      font-weight: 600;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .btn-outline-secondary:hover {
      background-color: #e83e8c;
      border-color: #e83e8c;
      color: #fff;
      box-shadow: 0 4px 12px rgb(232 62 140 / 0.3);
    }

    /* Responsive kecil */
    @media (max-width: 575.98px) {
      form .col-md-3,
      form .col-md-4,
      form .col-md-2 {
        flex: 0 0 100%;
        max-width: 100%;
      }
    }
  </style>
</head>
<body>
  <div class="container mt-4">
    <div class="hero shadow-lg">
      <h1>Selamat Datang</h1>
      <h1>🛍️Toko Alat Tulis Kinthana🛍️</h1>
      <p>Kelola Data Barang, Pembeli, dan Transaksi Penjualan Anda dengan Mudah!</p>
    </div>

    <!-- Fitur CRUD -->
    <div class="row g-4 justify-content-center">
      <div class="col-md-3">
        <div class="card feature-card shadow-sm text-center">
          <div class="card-body">
            <i class="bi bi-box-seam display-4 text-primary"></i>
            <h5 class="card-title mt-3">Kelola Barang</h5>
            <a href="barang.php" class="btn btn-outline-primary">Masuk</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card feature-card shadow-sm text-center">
          <div class="card-body">
            <i class="bi bi-person-lines-fill display-4 text-success"></i>
            <h5 class="card-title mt-3">Kelola Pembeli</h5>
            <a href="pembeli.php" class="btn btn-outline-success">Masuk</a>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card feature-card shadow-sm text-center">
          <div class="card-body">
            <i class="bi bi-receipt display-4 text-warning"></i>
            <h5 class="card-title mt-3">Kelola Transaksi</h5>
            <a href="transaksi.php" class="btn btn-outline-warning">Masuk</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Statistik -->
    <div class="row mt-5 text-center">
      <h3 class="mb-4">📊 Statistik Penjualan</h3>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="text-primary">Total Transaksi</h5>
            <p class="display-6 fw-bold"><?= $total_transaksi ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="text-success">Total Pendapatan</h5>
            <p class="display-6 fw-bold">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body">
            <h5 class="text-warning">Barang Terlaris</h5>
            <p class="display-6 fw-bold"><?= htmlspecialchars($barang_terlaris) ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Laporan -->
    <div class="mt-5">
      <h3 class="text-center mb-4">🔍 Laporan Transaksi</h3>
      <form method="GET" class="row g-3 justify-content-center mb-4 align-items-end">
        <div class="col-md-3">
          <label class="form-label fw-semibold">Tanggal Transaksi</label>
          <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-semibold">Nama Pembeli</label>
          <input type="text" name="nama_pembeli" class="form-control" placeholder="Cari nama pembeli..." value="<?= $nama_pembeli ?>">
        </div>
        <div class="col-md-2 d-grid">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-pink"><i class="bi bi-search"></i> Tampilkan</button>
        </div>
      </form>

      <div id="laporan" class="card shadow-sm">
        <div class="card-body p-0">
          <table class="table table-bordered table-striped table-pink mb-0">
            <thead>
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pembeli</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($hasil_transaksi) > 0): ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil_transaksi)): ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d-m-Y H:i:s', strtotime($row['tanggal'])) ?></td>
                    <td><?= strtoupper(htmlspecialchars($row['nama_pembeli'])) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= $row['jumlah'] ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="6" class="text-muted text-center">Tidak ada data transaksi</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="text-center mt-3">
        <button class="btn btn-outline-secondary" onclick="window.print()">
          <i class="bi bi-printer"></i> Cetak Laporan
        </button>
      </div>
    </div>

    <footer>
      <p>© <?= date('Y') ?> Toko Kinthana | Dilindungi Hak Cipta</p>
    </footer>
  </div>
</body>
</html>
