<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keahlian Cabang Olahraga</title>
    <link rel="stylesheet" href="keahlianolahraga.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="">Home</a></li>
            <li><a href="nomorlisensi.html">Nomor Lisensi</a></li>
            <li><a href="keahlianolahraga.html">Keahlian Olahraga</a></li>
            <li><a href="pelatihmitravenue.html">Pelatih Mitra Venue</a></li>
        </ul>
    </nav>

    <form action="index.php" method="POST" enctype="multipart/form-data">
        <div class="tambah-keahlian">
            <h2>Tambah Keahlian Olahraga</h2>

            <div class="isi-kolom">
                <div class="olahraga">
                    <label value="olahraga">Keahlian Olahraga:</label>
                    <input type="text" id="olahraga">
                </div>

                <div class="pelatih">
                    <label value="pelatih">Pilih Pelatih: </label>
                    <select>
                        <option value="">-- Pilih Pelatih --</option>
                        <?php
                        $query_pelatih = mysqli_query($koneksi, "SELECT * FROM pelatih");
                        while ($p = mysqli_fetch_assoc($query_pelatih)) {
                            echo "<option value='". $p['id'] . "'>" . $p['nama_pelatih'] . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="dokumen">
                    <label value="dokumen">Tambah Lisensi: </label>
                    <input type="file" id="dokumen" name="lisensi" accept=".pdf" required>
                </div>
            </div>
            
            <button type="submit" name="tambah">Tambah</button>
        </div>
    </form>
</body>
</html>