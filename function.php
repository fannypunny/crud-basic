<?php
require "konek.php";

function tampil() {
    global $konek;
    return mysqli_query($konek, "SELECT * FROM anggota");
}

function tampilUpdate($id) {
    global $konek;
    return mysqli_query($konek, "SELECT * FROM anggota WHERE id='$id'");
}

function tambah($nama, $status) {
    global $konek;
    $query = "INSERT INTO anggota (nama, status) VALUES ('$nama', '$status')";
    mysqli_query($konek, $query);
    return mysqli_affected_rows($konek);
}

function update($id, $nama, $status) {
    global $konek;
    $query = "UPDATE anggota SET nama='$nama', status='$status' WHERE id='$id'";
    mysqli_query($konek, $query);
    return mysqli_affected_rows($konek);
}

function hapus($id) {
    global $konek;
    mysqli_query($konek, "DELETE FROM anggota WHERE id='$id'");
    return mysqli_affected_rows($konek);
}
?>