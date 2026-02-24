<?php
include '../../app.php';
include './show.php';

$storages = "../../../storages/profile/";

// ==============================
// HAPUS FILE BANNER
// ==============================
if (!empty($profile->banner) && file_exists($storages . $profile->banner)) {
    unlink($storages . $profile->banner);
}

// ==============================
// HAPUS FILE LOGO
// ==============================
if (!empty($profile->logo) && file_exists($storages . $profile->logo)) {
    unlink($storages . $profile->logo);
}

// ==============================
// HAPUS DATA DATABASE
// ==============================
$id = $profile->id;

$qDelete = "DELETE FROM profile WHERE id = '$id'";
$result = mysqli_query($connect, $qDelete) or die(mysqli_error($connect));

// ==============================
// CEK HASIL
// ==============================
if ($result) {
    echo " 
    <script>    
        alert('Data berhasil dihapus');
        window.location.href='../../pages/profile/index.php';
    </script>
    ";
} else {
    echo "
    <script>    
        alert('Data gagal dihapus');
        window.location.href='../../pages/profile/index.php';
    </script>
    ";
}