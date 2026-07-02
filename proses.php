<?php

include "config/database.php";
include "config/session.php";

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT users.*, roles.nama_role
        FROM users
        JOIN roles ON users.id_role = roles.id_role
        WHERE username = '$username'
        LIMIT 1
    ");

    $data = mysqli_fetch_assoc($query);

    if ($data) {

        if (password_verify($password, $data['password'])) {

            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama'] = $data['nama_lengkap'];
            $_SESSION['role'] = $data['nama_role'];

            if ($data['nama_role'] == 'petugas') {

                header("Location: petugas/dashboard.php");

            } elseif ($data['nama_role'] == 'pimpinan') {

                header("Location: pimpinan/dashboard.php");

            } elseif ($data['nama_role'] == 'nelayan') {

                header("Location: nelayan/dashboard.php");

            }

            exit;

        } else {

            echo "Password salah";
        }

    } else {

        echo "Username tidak ditemukan";
    }
}
?>