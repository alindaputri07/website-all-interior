<?php
include '../../app.php';

if (isset($_POST['tombol'])) {

    $imageOld = $_FILES['image']['tmp_name'];
    $imageNew = time() . ".png";
    $nama = escapeString($_POST['nama']);
    $deskripsi = escapeString($_POST['deskripsi']);
    $tanggal = escapeString($_POST['tanggal']);


    $storages = "../../../storages/katalog/";
    if (move_uploaded_file($imageOld, $storages . $imageNew)) {
        $qInsert = "INSERT INTO katalog(image, nama, deskripsi, tanggal) VALUES('$imageNew', '$nama', '$deskripsi', '$tanggal')";

        mysqli_query($connect, $qInsert) or die(mysqli_error($connect));
        echo " 
    <script>    
        alert('Data berhasil ditambah');
        window.location.href='../../pages/katalog/index.php';
    </script>
            ";
    } else {
        echo "
    <script>    
        alert('Data gagal ditambah');
        window.location.href='../../pages/katalog/create.php';
    </script>
    ";
    }
}