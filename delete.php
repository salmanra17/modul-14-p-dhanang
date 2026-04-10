<?php
include "koneksi.php";
$nis = $_GET['nis'];
$query = "DELETE FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
if($hasil) {
?>
<script>document.location.href="tampil.php";</script>
<?php
} else {
    echo "Gagal hapus data: " . mysqli_error($koneksi);
}
?>