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
                        <h3 class="page-title mb-0 p-0">Edit social_media</h3>
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="./index.php">social_media</a></li>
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
                                <h5>Edit Data social_media</h5>
                            </div>

                            <div class="card-body">
                                <?php
                                include '../../actions/social_media/show.php';
                                ?>

                                <form action="../../actions/social_media/update.php?id=<?= $social_media->id ?>" method="post" enctype="multipart/form-data">

                                    <!-- Link -->
                                    <div class="mb-3">
                                        <label class="form-label">Link Social Media</label>
                                        <input type="url" 
                                               name="link" 
                                               class="form-control"
                                               placeholder="masukan link social media"
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Gambar Saat Ini</label><br>
                                        <img src="../../../storages/social_media/<?= $social_media->image ?>" width="150" class="mb-2">
                                        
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
