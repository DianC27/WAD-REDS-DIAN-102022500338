<?php
include 'koneksi.php'; 

if (isset($_POST['tambah'])) {
    $keahlian_olahraga = $_POST['keahlian_olahraga'];
    $id_pelatih = $_POST['pelatih'];

    $nama_file = $_FILES ['lisensi']['name'];
    $ukuran_file = $_FILES['lisensi']['size'];
    $tmp_name = $_FILES['lisensi']['tmp_name'];

    $ekstensi_valid = ['pdf'];
    $ekstensi_file = explode('.', $nama_file);

    if (!in_array($ekstensi_file, $ekstensi_valid)) {
        echo "<script>alert('Ekstensi file tidak valid! Harap upload file PDF.');</script>";
        return;
    }

    $nama_file_baru = uniqid() . '.' . $ekstensi_file;
    $tujuan = 'uploads/' . $nama_file_baru;

    if (move_uploaded_file($tmp_name, $tujuan)) {
        $query = "INSERT INTO keahlian_olahraga (keahlian_olahraga, pelatih_id, lisensi) VALUES ('$keahlian', '$pelatih_id', '$nama_file_baru')";
        $result = mysqli_query($koneksi, $query);
        if ($result) {
            echo "<script>alert('Data keahlian olahraga berhasil ditambahkan!');</script>";
        } else {
            echo "<script>alert('Gagal menyimpan ke database.');</script>";
        }
    } else {
        echo "<script>alert('Gagal mengupload file lisensi.');</script>";
    }
}
?>