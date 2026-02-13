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
    background: #ffffff;
    border-right: 1px solid #e5e5e5;
}

/* CONTENT */
.content-area {
    flex: 1;
    padding: 25px;
    background: #f5f6fa;
    overflow-x: auto;
}

/* CARD */
.card {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.06);
    border: none;
}

.card-header {
    background: #ffffff;
    border-bottom: 1px solid #eee;
    font-weight: 600;
}

/* FORM */
.form-label {
    font-weight: 500;
}

.btn {
    min-width: 100px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .main-layout {
        flex-direction: column;
    }

    .sidebar-area {
        width: 100%;
    }

    .content-area {
        padding: 15px;
    }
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
            <div class="page-breadcrumb mb-4">
                <h3 class="page-title mb-2">Tambah Social Media</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="./index.php">Social Media</a>
                        </li>
                        <li class="breadcrumb-item active">Tambah</li>
                    </ol>
                </nav>
            </div>

            <!-- Content -->
            <div class="container-fluid p-0">
                <div class="row justify-content-center">
                    <div class="col-lg-15 col-md-11 col-12">
                        <div class="card">
                            <div class="card-header">
                                Tambah Data Social Media
                            </div>

                            <div class="card-body">
                                <form action="../../actions/social_media/store.php" 
                                      method="POST" 
                                      enctype="multipart/form-data">

                                    <!-- Link -->
                                    <div class="mb-3">
                                        <label class="form-label">Link Social Media</label>
                                        <input type="url" 
                                               name="link" 
                                               class="form-control"
                                               placeholder="masukan link social media"
                                               required>
                                    </div>

                                    <!-- Image -->
                                    <div class="mb-3">
                                        <label class="form-label">Upload Icon / Gambar</label>
                                        <input type="file" 
                                               name="image" 
                                               class="form-control"
                                               accept="image/*"
                                               required>
                                        <small class="text-muted">
                                            Format: JPG, PNG, SVG
                                        </small>
                                    </div>

                                    <!-- Button -->
                                    <div class="d-flex gap-2">
                                        <button type="submit" 
                                                class="btn btn-success" 
                                                name="tombol">
                                            Simpan
                                        </button>

                                        <a href="./index.php" 
                                           class="btn btn-secondary">
                                            Kembali
                                        </a>
                                    </div>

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
