<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa Ekstrakurikuler</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f0f4f8; padding: 30px; }
        h2 { color: #0000cc; margin-bottom: 15px; }
        table { border-collapse: collapse; width: 100%; background: white; }
        th { background-color: #0000cc; color: white; padding: 8px 12px; font-size: 14px; }
        td { border: 1px solid #ccc; padding: 8px 12px; font-size: 14px; }
        tr:hover { background-color: #f0f0ff; }
        a { color: #0000cc; text-decoration: none; margin-right: 5px; }
        a:hover { text-decoration: underline; }
        .btn-daftar { 
            display: inline-block; margin-bottom: 15px; padding: 6px 16px; 
            background-color: #0000cc; color: white; border-radius: 3px; 
        }
        .btn-daftar:hover { background-color: #0000aa; color: white; }
    </style>
</head>
<body>

<h2>Data Siswa Ekstrakurikuler</h2>
<a href="formulir.php" class="btn-daftar">+ Daftar Baru</a>

<?php
include "koneksi.php";
$query = "SELECT * FROM tb_siswa";
$hasil = mysqli_query($koneksi, $query);
$jum = mysqli_num_rows($hasil);
echo "<p style='margin-bottom:10px;'>Total Data : <b>$jum siswa</b></p>";
?>

<table>
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Tgl Lahir</th>
        <th>Kota</th>
        <th>JK</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    while($data = mysqli_fetch_array($hasil)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $data['nis']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['kelas']; ?></td>
        <td><?php echo $data['ttl']; ?></td>
        <td><?php echo $data['kota']; ?></td>
        <td><?php echo $data['jk']; ?></td>
        <td>
            <a href="detail.php?nis=<?php echo $data['nis']; ?>">Detail</a>
            <a href="form_update.php?nis=<?php echo $data['nis']; ?>">Edit</a>
            <a href="delete.php?nis=<?php echo $data['nis']; ?>" onclick="return confirm('Yakin mau hapus?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>