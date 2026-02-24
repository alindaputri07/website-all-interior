<?php 
include '../../partials/header.php';
include '../../partials/navbar.php'; 
?>

<style>
/* LAYOUT UTAMA */
.main-layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar-area {
    width: 250px;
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

            <!-- Breadcrumb -->
            <div class="page-breadcrumb mb-3">
                <div class="row align-items-center">
                    <div class="col-md-6 col-8 align-self-center">
                        <h3 class="page-title mb-0 p-0">Edit profile</h3>
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./index.php">profile</a></li>
                                <li class="breadcrumb-item active">Edit</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Edit Data profile</h5>
                            </div>

                            <div class="card-body">
                                <?php
                                include '../../actions/profile/show.php';
                                ?>

                                <form action="../../actions/profile/update.php?id=<?= $profile->id ?>" method="post" enctype="multipart/form-data">

                                    <div class="mb-3">
                                        <label for="namaInput" class="form-label">Nama</label>
                                        <input type="text" name="nama" class="form-control" id="namaInput" placeholder="Masukan Nama...." required value="<?= $profile->nama ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="deskripsiInput" class="form-label">deskripsi</label>
                                        <input type="text" name="deskripsi" class="form-control" id="deskripsiInput" placeholder="Masukan keterangan...." required value="<?= $profile->deskripsi ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="alamatInput" class="form-label">Alamat</label>
                                        <textarea name="alamat" id="alamat" class="form-control" placeholder="Masukan alamat" rows="5"><?= $profile->alamat ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <img class="w-25" src="../../../storages/profile/<?= $profile->logo ?>" alt="">
                                        <label for="logoInput" class="form-label"></label>
                                        <input type="file" name="logo" class="form-control" id="logoInput">
                                    </div>

                                    <div class="mb-3">
                                        <img class="w-25" src="../../../storages/profile/<?= $profile->banner ?>" alt="">
                                        <label for="bannerInput" class="form-label">pilih gambar</label>
                                        <input type="file" name="banner" class="form-control" id="bannerInput">
                                    </div>
                                    <button type="submit" class="btn btn-success" name="tombol">Simpan</button>
                                    <a href="./index.php" class="btn btn-secondary">Kembali</a>

                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
include '../../partials/footer.php';
include '../../partials/script.php';
?>
