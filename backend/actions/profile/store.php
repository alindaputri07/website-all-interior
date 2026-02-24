<?php
include '../../app.php';

if (isset($_POST['tombol'])) {
    $nama = escapeString($_POST['nama']);
    $deskripsi = escapeString($_POST['deskripsi']);
    $alamat = escapeString($_POST['alamat']);

    $bannerOld = $_FILES['banner']['tmp_name'];
    $bannerName = uniqid() . "_banner.png";
    $bannerPath = "../../../storages/profile/" . $bannerName;

    $logoOld = $_FILES['logo']['tmp_name'];
    $logoName = uniqid() . "_logo.png";
    $logoPath = "../../../storages/profile/" . $logoName;

    if (move_uploaded_file($bannerOld, $bannerPath) && move_uploaded_file($logoOld, $logoPath)) {
        $qInsert = "INSERT INTO profile (nama, deskripsi, alamat, banner, logo) 
    VALUES('$nama', '$deskripsi', '$alamat', '$bannerName', '$logoName')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo " 
    <script>    
        alert('Data berhasil ditambah');
        window.location.href='../../pages/profile/index.php';
    </script>
            ";
    } else {
        echo "
    <script>    
        alert('Data gagal ditambah');
        window.location.href='../../pages/profile/create.php';
    </script>
    ";
    }
}