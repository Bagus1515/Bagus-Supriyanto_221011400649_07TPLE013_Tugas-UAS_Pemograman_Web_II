<?php
$conn = mysqli_connect("localhost","root","","db_paspor");

if($conn){
    echo "✅ Koneksi database BERHASIL";
} else {
    echo "❌ Koneksi database GAGAL";
}
?>
