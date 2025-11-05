<?php
include 'koneksi.php';

$nama   = $_POST['nama'];
$gender   = $_POST['gender'];

$sql = "INSERT INTO coba (nama, gender) VALUES ('$nama', '$gender')";

if (mysqli_query($koneksi, $sql)) {
    echo "Data berhasil disimpan!";
    echo "<br><a href='form.html'>Kembali</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>