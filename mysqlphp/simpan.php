<?php 
include 'koneksi.php';

$nama = $_POST['nama'];
$pesan = $_POST['pesan'];

//inputan
$sql = "insert into tb_php(nama,pesan) values('$nama','$pesan')";
mysqli_query($koneksi,$sql);
?>
Terimakasih <?php echo $nama;?>,pesan anda :<?php echo $pesan ;?> <br>
<a href="index.php"> kembali ke halaman utama </a>