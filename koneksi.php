<?php
$server = "localhost";
$user = "rot";
$password = "aisyah_pplg4";

$koneksi = mysqli_connect("localhost","root","","aisyah_pplg4");

if( !$koneksi){
    die("Gagal terhubung dengan database:" .mysqli_connect_error());
}

?>