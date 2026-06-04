<?php
include "koneksi.php";
 
//ambil id detail dari url
$id = $_GET['id'];

//query hapus data berdasarkan id
$query = mysqli_query(($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'"));

//cek apakah query hapus berhasilatau tidak
if ($query) {
    echo "<script>alert('berhasil dihapus'); </script>";
} else {
    echo "<script>alert('gagal dihapus'); </script>";
}
?>