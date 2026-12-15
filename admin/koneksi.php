<?php

$host = "localhost";
$user = "root";
$pass= "";
$db = "rekam_medis";
// mysql_connect($host,$user,$pass) or die ("Koneksi Gagal");
// mysql_select_db($db) or die ("Database $db tidak ada");

$koneksi = mysqli_connect($host, $user, '', $db);

if(!$koneksi) {
die("Koneksi gagal ".mysqli_connect_errno()." - ".mysqli_connect_error());
}


?>