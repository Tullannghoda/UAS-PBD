<?php
session_start();
if (!isset($_SESSION['iduser'])) {
    header("Location: login.php");
    exit;
}
include 'konek.php';

// Ambil idretur dari URL
if (!isset($_GET['idretur'])) {
    echo "<script>alert('ID Retur tidak ditemukan!'); window.location='retur.php';</script>";
    exit;
}
$idretur = $_GET['idretur'];

// Ambil info retur (join penerimaan dan user)
$q_retur = $db->query("
    SELECT
        r.idretur,
        r.created_at AS tanggal_retur,
        r.idpenerimaan,
        u.username AS nama_user
    FROM returr r
    JOIN user u ON r.iduser = u.iduser
    WHERE r.idretur = $idretur
    LIMIT 1
")->fetch_assoc();

// Ambil detail retur, join dengan barang, penerimaan, dan alasan
$q_detail = $db->query("
    SELECT
        dr.iddetail_retur,
        dr.jumlah,
        dr.alasan,
        b.nama AS nama_barang,
        s.nama_satuan,
        dp.jumlah_terima,
        dp.harga_satuan_terima
    FROM detail_retur dr
    JOIN detail_penerimaan dp ON dr.iddetail_penerimaan = dp.iddetail_penerimaan
    JOIN barang b ON dp.idbarang = b.idbarang
    JOIN satuan s ON b.id_satuan = s.idsatuan
    WHERE dr.idretur = $idretur
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Detail Retur Barang</title>
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <div class="content-wrapper p-4">
    <section class="content-header">
      <h2>Detail Retur Barang</h2>
      <p><a href="retur.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></p>
    </section>
    <section class="content">
      <div class="card">
        <div class="card-header bg-info text-white">
          <h3 class="card-title">Info Retur</h3>
        </div>
        <div class="card-body">
          <?php if ($q_retur): ?>
          <table class="table table-borderless">
            <tr><th>ID Retur</th><td><?php echo $q_retur['idretur']; ?></td></tr>
            <tr><th>Tanggal Retur</th><td><?php echo $q_retur['tanggal_retur']; ?></td></tr>
            <tr><th>ID Penerimaan</th><td><?php echo $q_retur['idpenerimaan']; ?></td></tr>
            <tr><th>User</th><td><?php echo $q_retur['nama_user']; ?></td></tr>
          </table>
          <?php else: ?>
          <p class="text-danger">Data retur tidak ditemukan.</p>
          <?php endif; ?>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header bg-success text-white">
          <h3 class="card-title">Detail Pengembalian Barang</h3>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID Detail Retur</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Jumlah Retur</th>
                <th>Harga Satuan</th>
                <th>Alasan Retur</th>
              </tr>
            </thead>
            <tbody>
              <?php
              if ($q_detail->num_rows > 0) {
                  while ($row = $q_detail->fetch_assoc()) {
                      echo "<tr>
                          <td>{$row['iddetail_retur']}</td>
                          <td>{$row['nama_barang']}</td>
                          <td>{$row['nama_satuan']}</td>
                          <td>{$row['jumlah']}</td>
                          <td>Rp " . number_format($row['harga_satuan_terima'], 0, ',', '.') . "</td>
                          <td>{$row['alasan']}</td>
                      </tr>";
                  }
              } else {
                  echo "<tr><td colspan='6' class='text-center'>Belum ada detail retur.</td></tr>";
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
