<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Siswa</title>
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
        .input-nis { width: 140px; background-color: #eee; }
        .input-nama { width: 280px; }
        .input-kota { width: 200px; }
        textarea { width: 280px; height: 55px; border: 1px solid #aaa; padding: 4px 6px; font-size: 14px; resize: vertical; }
        select.combo-kelas { width: 60px; font-size: 14px; border: 1px solid #aaa; padding: 2px; }
        select.listbox-ekskul { width: 160px; height: 110px; font-size: 14px; border: 1px solid #aaa; }
        .input-tgl { width: 60px; }
        .input-bln { width: 100px; }
        .input-thn { width: 70px; }
        input[type="radio"], input[type="checkbox"] { margin-right: 4px; }
        .hobby-label { display: block; margin-bottom: 4px; font-size: 14px; }
        .btn-row { margin-top: 18px; display: flex; gap: 8px; }
        .btn-row input[type="submit"], .btn-row a { padding: 5px 16px; font-size: 14px; background-color: #e0e0e0; border: 1px solid #aaa; cursor: pointer; text-decoration: none; color: black; }
    </style>
</head>
<body>
<div class="form-box">
    <h2>Edit Data Siswa</h2>
    <hr>

<?php
include "koneksi.php";
$nis = $_GET['nis'];
$query = "SELECT * FROM tb_siswa WHERE nis='$nis'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_array($hasil);

// pecah tanggal lahir
$ttl = explode('-', $data['ttl']); // [0]=tahun, [1]=bulan, [2]=tgl
$thn = $ttl[0];
$bln = $ttl[1];
$tgl = $ttl[2];

// pecah hobby jadi array
$hobi_arr = explode(', ', $data['hobi']);

// pecah ekskul jadi array
$ekskul_arr = explode(', ', $data['ekskul']);
?>

    <form method="POST" action="proses_update.php">
        <table>
            <tr>
                <td class="label">NIS</td>
                <td class="separator">:</td>
                <td class="input">
                    <input type="text" name="nis" class="input-nis" value="<?php echo $data['nis']; ?>" readonly>
                </td>
            </tr>
            <tr>
                <td class="label">Nama</td>
                <td class="separator">:</td>
                <td class="input">
                    <input type="text" name="nama" class="input-nama" value="<?php echo $data['nama']; ?>">
                </td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td class="separator">:</td>
                <td class="input">
                    <select name="kelas" class="combo-kelas">
                        <option value="X" <?php if($data['kelas']=='X') echo 'selected'; ?>>X</option>
                        <option value="XI" <?php if($data['kelas']=='XI') echo 'selected'; ?>>XI</option>
                        <option value="XII" <?php if($data['kelas']=='XII') echo 'selected'; ?>>XII</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="label">Tgl Lahir</td>
                <td class="separator"></td>
                <td class="input">
                    <input type="text" name="tgl" class="input-tgl" value="<?php echo $tgl; ?>">
                    /
                    <input type="text" name="bln" class="input-bln" value="<?php echo $bln; ?>">
                    /
                    <input type="text" name="thn" class="input-thn" value="<?php echo $thn; ?>">
                </td>
            </tr>
            <tr>
                <td class="label">Alamat</td>
                <td class="separator">:</td>
                <td class="input">
                    <textarea name="alamat"><?php echo $data['alamat']; ?></textarea>
                </td>
            </tr>
            <tr>
                <td class="label">Kota</td>
                <td class="separator">:</td>
                <td class="input">
                    <input type="text" name="kota" class="input-kota" value="<?php echo $data['kota']; ?>">
                </td>
            </tr>
            <tr>
                <td class="label">Jenis Kelamin</td>
                <td class="separator">:</td>
                <td class="input">
                    <label><input type="radio" name="jenis_kelamin" value="L" <?php if($data['jk']=='L') echo 'checked'; ?>> Laki-Laki</label>
                    &nbsp;
                    <label><input type="radio" name="jenis_kelamin" value="P" <?php if($data['jk']=='P') echo 'checked'; ?>> Perempuan</label>
                </td>
            </tr>
            <tr>
                <td class="label">Hobby</td>
                <td class="separator">:</td>
                <td class="input">
                    <?php
                    $hobi_list = ['Membaca','Olahraga','Menyanyi','Menari','Traveling'];
                    foreach($hobi_list as $h) {
                        $checked = in_array($h, $hobi_arr) ? 'checked' : '';
                        echo "<label class='hobby-label'><input type='checkbox' name='hobby[]' value='$h' $checked> $h</label>";
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <td class="label">Pilihan Ekskul</td>
                <td class="separator">:</td>
                <td class="input">
                    <select name="ekskul[]" multiple class="listbox-ekskul">
                        <?php
                        $ekskul_list = ['Pramuka','Basket','Volly','Band','Seni Tari','Robotic','Bulu Tangkis','Renang'];
                        foreach($ekskul_list as $e) {
                            $selected = in_array($e, $ekskul_arr) ? 'selected' : '';
                            echo "<option value='$e' $selected>$e</option>";
                        }
                        ?>
                    </select>
                    <br><small style="color:#666;font-size:11px;">Ctrl+klik untuk pilih banyak</small>
                </td>
            </tr>
        </table>
        <div class="btn-row">
            <input type="submit" name="submit" value="Simpan">
            <a href="tampil.php">Batal</a>
        </div>
    </form>
</div>
</body>
</html>