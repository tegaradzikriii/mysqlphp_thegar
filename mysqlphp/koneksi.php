<?php 
$host = "localhost";
$user = "root";
$pass ="";
$db = "db_php";
$koneksi= mysqli_connect($host,$user,$pass,$db) ;
if ($koneksi == false ) {
    die ("koneksi Gagal");
}

//input
$nama ="hawimau";
$pesan ="miauw miauw";

$sql ="Insert into tb_php (nama,pesan)values('$nama','$pesan')";
mysqli_query($koneksi,$sql);?>