<?php
include 'koneksi.php';

$aksi = $_GET['aksi'] ?? '';

// TAMBAH BARANG
if ($aksi == 'tambah') {
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah      = $_POST['jumlah'];
    $kondisi     = $_POST['kondisi'];

    $query = "INSERT INTO barang (kode_barang, nama_barang, jumlah, kondisi) 
              VALUES ('$kode_barang', '$nama_barang', '$jumlah', '$kondisi')";
    mysqli_query($conn, $query);
    header("Location: index.php");
}

// UBAH BARANG
if ($aksi == 'ubah') {
    $id          = $_POST['id'];
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah      = $_POST['jumlah'];
    $kondisi     = $_POST['kondisi'];

    $query = "UPDATE barang SET 
              kode_barang = '$kode_barang', 
              nama_barang = '$nama_barang', 
              jumlah = '$jumlah', 
              kondisi = '$kondisi' 
              WHERE id = '$id'";
    mysqli_query($conn, $query);
    header("Location: index.php");
}

// HAPUS BARANG
if ($aksi == 'hapus') {
    $id = $_GET['id'];
    $query = "DELETE FROM barang WHERE id = '$id'";
    mysqli_query($conn, $query);
    header("Location: index.php");
}
?>