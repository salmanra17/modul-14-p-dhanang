<?php
include "koneksi.php";

$nis    = $_POST['nis'];
$nama   = $_POST['nama'];
$kelas  = $_POST['kelas'];
$tgl    = $_POST['tgl'];
$bln    = $_POST['bln'];
$thn    = $_POST['thn'];
$ttl    = "$thn-$bln-$tgl";
$alamat = $_POST['alamat'];
$kota   = $_POST['kota'];
$jk     = $_POST['jenis_kelamin'];

if(isset($_POST['hobby'])) {
    $hobi = implode(', ', $_POST['hobby']);
} else {
    $hobi = '';
}

if(isset($_POST['ekskul'])) {
    $ekskul = implode(', ', $_POST['ekskul']);
} else {
    $ekskul = '';
}

$query = "UPDATE tb_siswa SET 
    nama='$nama', kelas='$kelas', ttl='$ttl', 
    alamat='$alamat', kota='$kota', jk='$jk', 
    hobi='$hobi', ekskul='$ekskul' 
    WHERE nis='$nis'";

$hasil = mysqli_query($koneksi, $query);

if($hasil) {
    header('location:tampil.php');
} else {
    echo "Gagal update data: " . mysqli_error($koneksi);
}
?>