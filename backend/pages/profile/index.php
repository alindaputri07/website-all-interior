<?php 
include '../../partials/header.php';
include '../../partials/navbar.php'; 

$qprofile = "SELECT * FROM profile";
$result = mysqli_query($connect, $qprofile) or die(mysqli_error($connect));
?>

<style>
/* LAYOUT UTAMA */
.main-layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar-area {
    width: 250px; /* lebar sidebar */
    flex-shrink: 0;
    background: #fff;
    border-right: 1px solid #ddd;
}

/* CONTENT */
.content-area {
    flex: 1;
    padding: 20px;
    background: #f5f6fa;
    overflow-x: auto;
}

/* TABLE RESPONSIVE */
.table-responsive {
    overflow-x: auto;
}

/* CARD */
.card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}
</style>

<div class="main-layout">

    <!-- SIDEBAR -->
    <div class="sidebar-area">
        <?php include '../../partials/sidebar.php'; ?>
    </div>

    <!-- CONTENT -->
    <div class="content-area">

        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row align-items-center">
                    <div class="col-md-6 col-8 align-self-center">
                        <h3 class="page-title mb-0 p-0">Dashboard</h3>
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12">

                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">profile</h4>
                                <a href="./create.php" class="btn btn-success rounded-circle p-2">Tambah</a>
                                <div class="table-responsive">
                                    <table class="table user-table no-wrap">
                                        <thead>
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th class="text-center">Nama</th>
                                                <th class="text-center">Deskripsi</th>
                                                <th class="text-center">Logo</th>
                                                <th class="text-center">Banner</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                <?php
                                $no = 1;
                                $maxLength = 100; // batas karakter deskripsi
                                while ($item = $result->fetch_object()):
                                    // limit deskripsi
                                    $deskripsi = $item->deskripsi;
                                    if (strlen($deskripsi) > $maxLength) {
                                        $deskripsi = substr($deskripsi, 0, $maxLength) . '...';
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $no ?></td>
                                        <td class="text-center"><?= $item->nama ?></td>
                                        <td class="text-center"><?= $item->alamat ?></td>
                                         <td class="text-center"><?= $item->deskripsi ?></td>
                                         <td class="text-center">
                                            <img src="../../../storages/profile/<?= $item->logo ?>" alt="Gambar" width="100" height="100">
                                        </td>
                                         <td class="text-center">
                                            <img src="../../../storages/profile/<?= $item->banner ?>" alt="Gambar" width="100" height="100">
                                        </td>
                                       <td class="text-center">
    <a href="./detail.php?id=<?= $item->id ?>" 
       class="btn btn-success btn-sm me-1" title="Detail">
        <i class="ti ti-eye"></i> Detail
    </a>

    <a href="./edit.php?id=<?= $item->id ?>" 
       class="btn btn-warning btn-sm me-1" title="Edit">
        <i class="ti ti-edit"></i> Edit
    </a>

    <a href="../../actions/profile/destroy.php?id=<?= $item->id ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')" 
       title="Hapus">
        <i class="ti ti-trash"></i> Hapus
    </a>
</td>

                                    </tr>
                                <?php
                                    $no++;
                                endwhile;
                                ?>
                            </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</div>
<style>
    .deskripsi-col {
    max-width: 250px;      /* batasi lebar */
    white-space: normal;   /* biar bisa turun */
    word-wrap: break-word; /* pecah kata panjang */
    text-align: left;      /* biar rapi */
}
</style>

<?php 
include '../../partials/footer.php'; 
include '../../partials/script.php'; 
?>
