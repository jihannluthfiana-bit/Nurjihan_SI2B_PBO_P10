<?php
class database
{
  var $host = "localhost";
  var $username = "root";
  var $password = "";
  var $database = "belajar_oop";
  var $koneksi = "";

  function __construct()
  {
    $this->koneksi = mysqli_connect($this->host, $this->username, $this->password, $this->database);
    if (mysqli_connect_error()) {
      echo "Koneksi database gagal! : " . mysqli_connect_error();
    }
  }

  // === LOGIN FUNCTION ===
  function cek_login($username)
  {
    $query = mysqli_query($this->koneksi, "SELECT * FROM user WHERE username = '$username'");
    return mysqli_fetch_assoc($query);
  }

  // === CRUD BARANG ===
  function tampil_data()
  {
    $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang");
    while ($row = mysqli_fetch_array($data)) {
      $hasil[] = $row;
    }
    return $hasil;
  }

  function tambah_data($nama_barang, $stok, $harga_beli, $harga_jual)
  {
    mysqli_query($this->koneksi, "INSERT INTO tb_barang VALUES ('', '$nama_barang', '$stok', '$harga_beli', '$harga_jual')");
  }

  function tampil_edit_data($id_barang)
  {
    $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE id_barang='$id_barang'");
    while ($row = mysqli_fetch_array($data)) {
      $hasil[] = $row;
    }
    return $hasil;
  }

  function edit_data($id_barang, $nama_barang, $stok, $harga_beli, $harga_jual)
  {
    mysqli_query($this->koneksi, "UPDATE tb_barang 
             SET nama_barang='$nama_barang', stok='$stok', harga_beli='$harga_beli', harga_jual='$harga_jual' 
             WHERE id_barang='$id_barang'");
  }

  function delete_data($id_barang)
  {
    mysqli_query($this->koneksi, "DELETE FROM tb_barang WHERE id_barang='$id_barang'");
  }

  function cari_data($nama_barang)
  {
    $data = mysqli_query($this->koneksi, "SELECT * FROM tb_barang WHERE nama_barang LIKE '%$nama_barang%'");
    while ($row = mysqli_fetch_array($data)) {
      $hasil[] = $row;
    }
    return $hasil;
  }
}
?>
