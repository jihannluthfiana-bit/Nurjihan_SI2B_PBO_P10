<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include('koneksi.php');

$db = new database();
$data_barang = $db->tampil_data();
$koneksi = mysqli_connect("localhost", "root", "", "belajar_oop");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Barang</title>
  <style type="text/css">
    form {
      background: white;
      margin: 20px;
      color: black;
    }
  </style>
</head>

<body>
  <h2>Data Barang</h2>
  <p>Login sebagai: <b><?php echo $_SESSION['username']; ?></b></p>
  <a href="tambah_data.php">Tambah Data</a> |
  <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>

  <form method="get">
    <input type="text" name="cari" placeholder="Cari Nama Barang">
    <input type="submit" value="Cari">
  </form>

  <?php
  if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    echo "<b>Hasil pencarian : " . htmlspecialchars($cari) . "</b>";
  }
  ?>

  <table border="1">
    <tr>
      <th>No</th>
      <th>Barang</th>
      <th>Stok</th>
      <th>Harga Beli</th>
      <th>Harga Jual</th>
      <th>Action</th>
    </tr>

    <?php
    $no = 1;
    foreach ($data_barang as $row) {
    ?>
      <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $row['nama_barang']; ?></td>
        <td><?php echo $row['stok']; ?></td>
        <td><?php echo $row['harga_beli']; ?></td>
        <td><?php echo $row['harga_jual']; ?></td>
        <td>
          <a href="edit_data.php?id_barang=<?php echo $row['id_barang']; ?>">Edit</a> |
          <a href="proses_barang.php?id_barang=<?php echo $row['id_barang']; ?>&action=delete" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</body>
</html>
