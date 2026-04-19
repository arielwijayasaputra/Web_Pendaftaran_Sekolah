<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "db_spmb";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal");
}

?>