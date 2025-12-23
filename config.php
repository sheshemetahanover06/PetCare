<?php
$conn = mysqli_connect("localhost", "root", "", "petcare");

if (!$conn) {
    die("Koneksi gagal!");
}
