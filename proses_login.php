<?php
session_start();
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $data = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($data);

    if ($cek > 0) {
        $d = mysqli_fetch_assoc($data);
        $_SESSION['username'] = $d['username'];
        $_SESSION['role'] = $d['role'];

        if ($d['role'] === 'admin') {
            header("Location: admin.php");
            exit;
        } else {
            header("Location: kasir.php");
            exit;
        }
    } else {
        header("Location: login.php?error=1");
        exit;
    }
}
?>

