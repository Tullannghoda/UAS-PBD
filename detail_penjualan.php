<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}
include 'konek.php';

// Ambil idpenjualan dari URL
if (!isset($_GET['idpenjualan'])) {
    echo "<script>alert('ID Penjualan tidak ditemukan!'); window.location='penjualan.php';</script>";
    exit;
}
$idpenjualan = $_GET['idpenjualan'];

// Ambil info penjualan (dari view juga bisa)
$q_penjualan = $db->query("
    SELECT 
        idpenjualan, 
        tanggal_penjualan, 
        nama_user, 
        margin_persen
    FROM view_detail_penjualan
    WHERE idpenjualan = $idpenjualan
    LIMIT 1
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Detail Penjualan</title>
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-4">
    <section class="content-header">
      <h2>Detail Penjualan</h2>
      <p><a href="penjualan.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></p>
    </section>

    <section class="content">
      <div class="card">
        <div class="card-header bg-info text-white">
          <h3 class="card-title">Informasi Penjualan</h3>
        </div>
        <div class="card-body">
          <?php if ($q_penjualan): ?>
          <table class="table table-borderless">
            <tr><th>ID Penjualan</th><td><?php echo $q_penjualan['idpenjualan']; ?></td></tr>
            <tr><th>Tanggal Penjualan</th><td><?php echo $q_penjualan['tanggal_penjualan']; ?></td></tr>
            <tr><th>User</th><td><?php echo $q_penjualan['nama_user']; ?></td></tr>
            <tr><th>Margin (%)</th><td><?php echo $q_penjualan['margin_persen']; ?></td></tr>
          </table>
          <?php else: ?>
          <p class="text-danger">Data penjualan tidak ditemukan.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header bg-success text-white">
          <h3 class="card-title">Daftar Barang Terjual</h3>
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
                <th>Jumlah</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $q_detail = $db->query("
                  SELECT 
                      iddetail_penjualan, 
                      nama_barang, 
                      jenis_barang, 
                      nama_satuan, 
                      harga_satuan, 
                      jumlah, 
                      subtotal 
                  FROM view_detail_penjualan
                  WHERE idpenjualan = $idpenjualan
              ");

              if ($q_detail->num_rows > 0) {
                  while ($row = $q_detail->fetch_assoc()) {
                      echo "<tr>
                          <td>{$row['iddetail_penjualan']}</td>
                          <td>{$row['nama_barang']}</td>
                          <td>{$row['jenis_barang']}</td>
                          <td>{$row['nama_satuan']}</td>
                          <td>Rp " . number_format($row['harga_satuan'], 0, ',', '.') . "</td>
                          <td>{$row['jumlah']}</td>
                          <td>Rp " . number_format($row['subtotal'], 0, ',', '.') . "</td>
                      </tr>";
                  }
              } else {
                  echo "<tr><td colspan='7' class='text-center'>Belum ada detail penjualan.</td></tr>";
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
