<?php
$host       = 'localhost';
$user       = 'root';
$pass       = '';
$db         = 'inventory';

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) { //cek koneksi
    die("Tidak bisa terkoneksi ke database");
}
?>