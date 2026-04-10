<?php
include "koneksi.php";

if(isset($_POST['submit'])) {
    $nis    = $_POST['nis'];
    $nama   = $_POST['nama'];
    $kelas  = $_POST['kelas'];
    $tgl    = $_POST['tgl'];
    $bln    = $_POST['bln'];
    $thn    = $_POST['thn'];
    $ttl    = "$thn-$bln-$tgl"; // format date MySQL: YYYY-MM-DD
    $alamat = $_POST['alamat'];
    $kota   = $_POST['kota'];
    $jk     = $_POST['jenis_kelamin'];

    // hobby diambil dari checkbox (array), digabung jadi satu teks
    if(isset($_POST['hobby'])) {
        $hobi = implode(', ', $_POST['hobby']);
    } else {
        $hobi = '';
    }

    // ekskul diambil dari listbox (array), digabung jadi satu teks
    if(isset($_POST['ekskul'])) {
        $ekskul = implode(', ', $_POST['ekskul']);
    } else {
        $ekskul = '';
    }

    $query = "INSERT INTO tb_siswa (nis, nama, kelas, ttl, alamat, kota, jk, hobi, ekskul) 
              VALUES ('$nis','$nama','$kelas','$ttl','$alamat','$kota','$jk','$hobi','$ekskul')";
    
    $hasil = mysqli_query($koneksi, $query);
    
    if($hasil) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='tampil.php';</script>";
    } else {
        echo "Gagal simpan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Ekstrakurikuler</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background-color: #f0f4f8; display: flex; justify-content: center; padding: 30px 15px; }
        .form-box { background-color: white; border: 2px solid #555; width: 560px; padding: 25px 35px 30px; }
        h2 { text-align: center; color: #0000cc; font-size: 20px; margin-bottom: 10px; }
        hr { border: none; border-top: 2px solid #333; margin-bottom: 18px; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
        td.label { width: 110px; font-size: 14px; vertical-align: top; padding-top: 4px; }
        td.separator { width: 15px; font-size: 14px; vertical-align: top; padding-top: 4px; }
        td.input { font-size: 14px; vertical-align: top; }
        input[type="text"] { border: 1px solid #aaa; padding: 4px 6px; font-size: 14px; }
        .input-nis { width: 140px; }
        .input-nama { width: 280px; }
        .input-kota { width: 200px; }
        .required { color: red; margin-left: 4px; }
        textarea { width: 280px; height: 55px; border: 1px solid #aaa; padding: 4px 6px; font-size: 14px; resize: vertical; }
        select.combo-kelas { width: 60px; font-size: 14px; border: 1px solid #aaa; padding: 2px; }
        select.listbox-ekskul { width: 160px; height: 110px; font-size: 14px; border: 1px solid #aaa; }
        .input-tgl { width: 60px; }
        .input-bln { width: 100px; }
        .input-thn { width: 70px; }
        input[type="radio"], input[type="checkbox"] { margin-right: 4px; }
        .hobby-label { display: block; margin-bottom: 4px; font-size: 14px; }
        .btn-row { margin-top: 18px; display: flex; gap: 8px; }
        .btn-row input[type="submit"], .btn-row input[type="reset"] { padding: 5px 16px; font-size: 14px; background-color: #e0e0e0; border: 1px solid #aaa; cursor: pointer; }
        .keterangan { margin-top: 10px; font-size: 13px; color: #444; }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Pendaftaran Ekstrakurikuler</h2>
    <hr>
    <form method="POST" action="">
        <table>
            <tr>
                <td class="label">NIS</td>
                <td class="separator">:</td>
                <td class="input">
                    <input type="text" name="nis" class="input-nis" required>
                    <span class="required">*</span>
                </td>
            </tr>
            <tr>
                <td class="label">Nama</td>
                <td class="separator">:</td>
                <td class="input">
                    <input type="text" name="nama" class="input-nama">
                </td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td class="separator">:</td>
                <td class="input">
                    <select name="kelas" class="combo-kelas">
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="label">Tgl Lahir</td>
                <td class="separator"></td>
                <td class="input">
                    <input type="text" name="tgl" class="input-tgl" placeholder="dd">
                    /
                    <input type="text" name="bln" class="input-bln" placeholder="bulan">
                    /
                    <input type="text" name="thn" class="input-thn" placeholder="yyyy">
                </td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td class="separator">:</td>
                <td class="input">
                    <textarea name="alamat"></textarea>
                </td>
            </tr>
            <tr>
                <td class="label">Kota</td>
                <td class="separator">:</td>
                <td class="input">
                    <input type="text" name="kota" class="input-kota">
                </td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="separator">:</td>
                <td class="input">
                    <label><input type="radio" name="jenis_kelamin" value="L"> Laki-Laki</label>
                    &nbsp;
                    <label><input type="radio" name="jenis_kelamin" value="P"> Perempuan</label>
                </td>
            </tr>
            <tr>
                <td class="label">Hobby</td>
                <td class="separator">:</td>
                <td class="input">
                    <label class="hobby-label"><input type="checkbox" name="hobby[]" value="Membaca"> Membaca</label>
                    <label class="hobby-label"><input type="checkbox" name="hobby[]" value="Olahraga"> Olahraga</label>
                    <label class="hobby-label"><input type="checkbox" name="hobby[]" value="Menyanyi"> Menyanyi</label>
                    <label class="hobby-label"><input type="checkbox" name="hobby[]" value="Menari"> Menari</label>
                    <label class="hobby-label"><input type="checkbox" name="hobby[]" value="Traveling"> Traveling</label>
                </td>
            </tr>
            <tr>
                <td class="label">Pilihan Ekskul</td>
                <td class="separator">:</td>
                <td class="input">
                    <select name="ekskul[]" multiple class="listbox-ekskul">
                        <option value="Pramuka">Pramuka</option>
                        <option value="Basket">Basket</option>
                        <option value="Volly">Volly</option>
                        <option value="Band">Band</option>
                        <option value="Seni Tari">Seni Tari</option>
                        <option value="Robotic">Robotic</option>
                        <option value="Bulu Tangkis">Bulu Tangkis</option>
                        <option value="Renang">Renang</option>
                    </select>
                    <br><small style="color:#666;font-size:11px;">Ctrl+klik untuk pilih banyak</small>
                </td>
            </tr>
        </table>
        <div class="btn-row">
            <input type="submit" name="submit" value="Kirim">
            <input type="reset" value="Cancel">
        </div>
        <p class="keterangan">* Harus Di isi</p>
    </form>
</div>
</body>
</html>