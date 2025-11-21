<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// Ganti dengan logika autentikasi sesuai kebutuhan Anda
if (validateCredentials($username, $password)) {
    $_SESSION['username'] = $username;
    header("Location: home.php");
    exit();
} else {
    echo "<script>alert('Username atau Password Salah!!!');</script>";
    include("login.php");
}

// Fungsi untuk validasi kredensial
function validateCredentials($username, $password) {
    // Ganti dengan logika validasi kredensial Anda, misalnya dengan query ke database atau metode autentikasi lainnya
    if ($username == "admin" && $password == "admin") {
        return true;
    } else {
        return false;
    }
}