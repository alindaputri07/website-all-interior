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
                        <h3 class="page-title mb-0 p-0">Edit Katalog</h3>
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./index.php">Katalog</a></li>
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
                                <h5>Edit Data Katalog</h5>
                            </div>

                            <div class="card-body">
                                <?php
                                include '../../actions/katalog/show.php';
                                ?>

                                <form action="../../actions/katalog/update.php?id=<?= $katalog->id ?>" method="post" enctype="multipart/form-data">

                                    <div class="mb-3">
                                        <label class="form-label">Nama</label>
                                        <input type="text" name="nama" class="form-control"
                                            placeholder="Masukan Nama..." required
                                            value="<?= $katalog->nama ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal</label>
                                        <input type="date" name="tanggal" class="form-control"
                                            placeholder="Masukan Tanggal..." required
                                            value="<?= $katalog->tanggal ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="4" required><?= $katalog->deskripsi ?></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Gambar Saat Ini</label><br>
                                        <img src="../../../storages/katalog/<?= $katalog->image ?>" width="150" class="mb-2">
                                        
                                        <input type="file" name="image" class="form-control">
                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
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
