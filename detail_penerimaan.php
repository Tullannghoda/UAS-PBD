<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}
include 'konek.php';

// Ambil idpenerimaan dari URL
if (!isset($_GET['idpenerimaan'])) {
    echo "<script>alert('ID Penerimaan tidak ditemukan!'); window.location='penerimaan.php';</script>";
    exit;
}
$idpenerimaan = $_GET['idpenerimaan'];

// Ambil informasi penerimaan (1 baris aja dari view)
$q_penerimaan = $db->query("
    SELECT 
        idpenerimaan,
        tanggal_penerimaan,
        idpengadaan,
        nama_vendor
    FROM view_detail_penerimaan
    WHERE idpenerimaan = $idpenerimaan
    LIMIT 1
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Detail Penerimaan</title>
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-4">
    <section class="content-header">
      <h2>Detail Penerimaan</h2>
      <p><a href="penerimaan.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></p>
    </section>

    <section class="content">
      <!-- Informasi Umum -->
      <div class="card">
        <div class="card-header bg-info text-white">
          <h3 class="card-title">Informasi Penerimaan</h3>
        </div>
        <div class="card-body">
          <?php if ($q_penerimaan): ?>
          <table class="table table-borderless">
            <tr><th>ID Penerimaan</th><td><?= $q_penerimaan['idpenerimaan']; ?></td></tr>
            <tr><th>Tanggal Penerimaan</th><td><?= $q_penerimaan['tanggal_penerimaan']; ?></td></tr>
            <tr><th>ID Pengadaan</th><td><?= $q_penerimaan['idpengadaan']; ?></td></tr>
            <tr><th>Vendor</th><td><?= $q_penerimaan['nama_vendor']; ?></td></tr>
          </table>
          <?php else: ?>
          <p class="text-danger">Data penerimaan tidak ditemukan.</p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Detail Barang Diterima -->
      <div class="card mt-3">
        <div class="card-header bg-success text-white">
          <h3 class="card-title">Daftar Barang Diterima</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID Detail</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Satuan</th>
                <th>Harga Satuan</th>
                <th>Jumlah Terima</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $q_detail = $db->query("
                  SELECT 
                      iddetail_penerimaan,
                      nama_barang,
                      jenis_barang,
                      nama_satuan,
                      harga_satuan_terima,
                      jumlah_terima,
                      sub_total_terima
                  FROM view_detail_penerimaan
                  WHERE idpenerimaan = $idpenerimaan
              ");

              if ($q_detail->num_rows > 0) {
                  while ($row = $q_detail->fetch_assoc()) {
                      echo "<tr>
                          <td>{$row['iddetail_penerimaan']}</td>
                          <td>{$row['nama_barang']}</td>
                          <td>{$row['jenis_barang']}</td>
                          <td>{$row['nama_satuan']}</td>
                          <td>Rp " . number_format($row['harga_satuan_terima'], 0, ',', '.') . "</td>
                          <td>{$row['jumlah_terima']}</td>
                          <td>Rp " . number_format($row['sub_total_terima'], 0, ',', '.') . "</td>
                      </tr>";
                  }
              } else {
                  echo "<tr><td colspan='7' class='text-center'>Belum ada data barang diterima.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </div>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
