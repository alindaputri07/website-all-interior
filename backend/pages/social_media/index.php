<?php 
include '../../partials/header.php';
include '../../partials/navbar.php'; 

// $createTable = "CREATE TABLE IF NOT EXISTS social_media (
//     id INT AUTO_INCREMENT PRIMARY KEY,
//     link VARCHAR(255) NOT NULL,
//     image VARCHAR(255) NOT NULL,
//     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// )";
// mysqli_query($connect, $createTable);

// /* ===============================
//    AMBIL DATA
// ================================ */
$qsocial_media = "SELECT * FROM social_media ORDER BY id DESC";
$result = mysqli_query($connect, $qsocial_media);

if (!$result) {
    die("Query error: " . mysqli_error($connect));
}
?>

<style>
/* LAYOUT */
.main-layout {
    display: flex;
    min-height: 100vh;
}

.sidebar-area {
    width: 250px;
    flex-shrink: 0;
    background: #fff;
    border-right: 1px solid #ddd;
}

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
    border: none;
}

/* TABLE */
.table-responsive {
    overflow-x: auto;
}

.table img {
    object-fit: cover;
    border-radius: 6px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .main-layout {
        flex-direction: column;
    }
    .sidebar-area {
        width: 100%;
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
            <div class="page-breadcrumb mb-3">
                <h3 class="page-title">Data Social Media</h3>
            </div>

            <!-- Content -->
            <div class="container-fluid p-0">
                <div class="card">
                    <div class="card-body">

                        <a href="create.php" class="btn btn-primary mb-3">
                            + Tambah Social Media
                        </a>

                        <div class="table-responsive">
                            <table class="table table-bordered text-center align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">No</th>
                                        <th width="120">Icon</th>
                                        <th>Link</th>
                                        <th width="180">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $no = 1;
                                if ($result->num_rows > 0):
                                    while ($item = $result->fetch_object()):
                                ?>
                                    <tr>
                                        <td><?= $no ?></td>

                                        <td class="text-center">
                                            <img src="../../../storages/social_media/<?= $item->image ?>" alt="Gambar" width="100" height="100">
                                        </td>

                                        <td>
                                            <a href="<?= $item->link ?>" target="_blank">
                                                <?= $item->link ?>
                                            </a>
                                        </td>

                                        <td>
                                            <a href="./edit.php?id=<?= $item->id ?>" 
                                               class="btn btn-warning btn-sm">
                                               Edit
                                            </a>

                                            <a href="../../actions/social_media/destroy.php?id=<?= $item->id ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Yakin hapus data?')">
                                               Hapus
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                        $no++;
                                    endwhile;
                                else:
                                ?>
                                    <tr>
                                        <td colspan="4">Belum ada data social media</td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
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
