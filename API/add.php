<?php
// Memasukkan koneksi database
include('koneksi.php');


// Mengambil data yang dikirim dari Raspberry Pi
if (isset($_GET["pir"])) {
    $distance = $_GET['pir'];


    // Query untuk menyimpan data jarak ke dalam tabel
    $sql = "INSERT INTO pir (pir) VALUES ($distance)";


    if (mysqli_query($koneksi,$sql)) {
        echo "Data berhasil disimpan";
    } else {
        echo "Error: " . $sql . "<br>" . $koneksi->error;
    }
} else {
    echo "Data tidak diterima.";
}


$koneksi->close();
?>