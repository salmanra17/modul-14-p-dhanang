<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Siswa</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f0f4f8; padding: 30px; }
        h2 { color: #0000cc; margin-bottom: 15px; }
        table { border-collapse: collapse; background: white; border: 2px solid #555; padding: 20px; }
        td { padding: 8px 15px; font-size: 14px; }
        td.label { font-weight: bold; width: 130px; }
        td.separator { width: 15px; }
        .btn-back { 
            display: inline-block; margin-top: 15px; padding: 6px 16px; 
            background-color: #0000cc; color: white; text-decoration: none; border-radius: 3px; 
        }
        .btn-back:hover { background-color: #0000aa; }
    </style>
</head>
<body>

<h2>Detail Siswa</h2>

<?php
include "koneksi.php";
$nis = $_GET['nis'];
$query = "SELECT * FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);
?>

<table>
    <tr>
        <td class="label">NIS</td>
        <td class="separator">:</td>
        <td><?php echo $data['nis']; ?></td>
    </tr>
    <tr>
        <td class="label">Nama</td>
        <td class="separator">:</td>
        <td><?php echo $data['nama']; ?></td>
    </tr>
    <tr>
        <td class="label">Kelas</td>
        <td class="separator">:</td>
        <td><?php echo $data['kelas']; ?></td>
    </tr>
    <tr>
        <td class="label">Tanggal Lahir</td>
        <td class="separator">:</td>
        <td><?php echo $data['ttl']; ?></td>
    </tr>
    <tr>
        <td class="label">Alamat</td>
        <td class="separator">:</td>
        <td><?php echo $data['alamat']; ?></td>
    </tr>
    <tr>
        <td class="label">Kota</td>
        <td class="separator">:</td>
        <td><?php echo $data['kota']; ?></td>
    </tr>
    <tr>
        <td class="label">Jenis Kelamin</td>
        <td class="separator">:</td>
        <td><?php echo $data['jk']; ?></td>
    </tr>
    <tr>
        <td class="label">Hobby</td>
        <td class="separator">:</td>
        <td><?php echo $data['hobi']; ?></td>
    </tr>
    <tr>
        <td class="label">Pilihan Ekskul</td>
        <td class="separator">:</td>
        <td><?php echo $data['ekskul']; ?></td>
    </tr>
</table>

<a href="tampil.php" class="btn-back">← Kembali</a>

</body>
</html>