<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}
include 'konek.php';

// Ambil idpengadaan dari URL
if (!isset($_GET['idpengadaan'])) {
    echo "<script>alert('ID Pengadaan tidak ditemukan!'); window.location='pengadaan.php';</script>";
    exit;
}
$idpengadaan = $_GET['idpengadaan'];

// Ambil info pengadaan (1 baris aja, dari view juga bisa)
$q_pengadaan = $db->query("
    SELECT 
        idpengadaan, 
        tanggal_pengadaan, 
        nama_vendor 
    FROM view_detail_pengadaan 
    WHERE idpengadaan = $idpengadaan 
    LIMIT 1
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Detail Pengadaan</title>
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-4">
    <section class="content-header">
      <h2>Detail Pengadaan</h2>
      <p><a href="pengadaan.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></p>
    </section>

    <section class="content">
      <div class="card">
        <div class="card-header bg-info text-white">
          <h3 class="card-title">Informasi Pengadaan</h3>
        </div>
        <div class="card-body">
          <?php if ($q_pengadaan): ?>
          <table class="table table-borderless">
            <tr><th>ID Pengadaan</th><td><?php echo $q_pengadaan['idpengadaan']; ?></td></tr>
            <tr><th>Tanggal Pengadaan</th><td><?php echo $q_pengadaan['tanggal_pengadaan']; ?></td></tr>
            <tr><th>Vendor</th><td><?php echo $q_pengadaan['nama_vendor']; ?></td></tr>
          </table>
          <?php else: ?>
          <p class="text-danger">Data pengadaan tidak ditemukan.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header bg-success text-white">
          <h3 class="card-title">Daftar Barang</h3>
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
                      iddetail_pengadaan, 
                      nama_barang, 
                      jenis_barang, 
                      nama_satuan, 
                      harga_satuan, 
                      jumlah, 
                      sub_total 
                  FROM view_detail_pengadaan
                  WHERE idpengadaan = $idpengadaan
              ");

              if ($q_detail->num_rows > 0) {
                  while ($row = $q_detail->fetch_assoc()) {
                      echo "<tr>
                          <td>{$row['iddetail_pengadaan']}</td>
                          <td>{$row['nama_barang']}</td>
                          <td>{$row['jenis_barang']}</td>
                          <td>{$row['nama_satuan']}</td>
                          <td>Rp " . number_format($row['harga_satuan'], 0, ',', '.') . "</td>
                          <td>{$row['jumlah']}</td>
                          <td>Rp " . number_format($row['sub_total'], 0, ',', '.') . "</td>
                      </tr>";
                  }
              } else {
                  echo "<tr><td colspan='7' class='text-center'>Belum ada detail pengadaan.</td></tr>";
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
