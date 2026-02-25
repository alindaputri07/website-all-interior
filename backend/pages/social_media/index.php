<?php 
include '../../partials/header.php';
include '../../partials/navbar.php'; 

$qsocial_media = "SELECT * FROM social_media ORDER BY id DESC";
$result = mysqli_query($connect, $qsocial_media);
if (!$result) {
    die("Query error: " . mysqli_error($connect));
}
?>

<style>
/* Layout utama */
.main-layout {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar-area {
    width: 250px;
    flex-shrink: 0;
    background: #fff;
    border-right: 1px solid #ddd;
}

/* Content */
.content-area {
    flex: 1;
    padding: 20px;
    background: #f5f6fa;
}

/* Card */
.card {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    padding: 20px;
}

/* Tabel */
.table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
    background-color: #fff;
    color: #000;
}

.table th, .table td {
    border: 1px solid #ddd;
    padding: 10px;
    vertical-align: middle;
}

/* Header tabel hitam seperti katalog */
.table th {
    background-color: #000;
    color: #fff;
    text-align: center;
}

/* Deskripsi/link dengan tombol aksi horizontal */
.link-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.link-col {
    max-width: 300px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Tombol aksi horizontal */
.actions-col {
    display: flex;
    gap: 5px;
    flex-shrink: 0;
}

.actions-col .btn {
    font-size: 0.85rem;
    padding: 5px 12px;
    border-radius: 5px;
    border: none;
    transition: transform 0.2s;
    white-space: nowrap;
}

.actions-col .btn:hover {
    transform: scale(1.05);
}

/* Warna tombol */
.btn-success { background-color: #28a745; color: #fff; }
.btn-warning { background-color: #ffc107; color: #000; }
.btn-danger { background-color: #dc3545; color: #fff; }

.btn-success:hover { background-color: #218838; }
.btn-warning:hover { background-color: #e0a800; color: #000; }
.btn-danger:hover { background-color: #c82333; }

/* Icon Social Media */
.table td img {
    border-radius: 8px;
    object-fit: cover;
    width: 80px;
    height: 80px;
}
</style>

<div class="main-layout">

    <!-- Sidebar -->
    <div class="sidebar-area">
        <?php include '../../partials/sidebar.php'; ?>
    </div>

    <!-- Content -->
    <div class="content-area">
        <div class="page-wrapper">
            <div class="page-breadcrumb mb-3">
                <h3 class="page-title">Data Social Media</h3>
            </div>

            <div class="card">
                <a href="create.php" class="btn btn-success mb-3">
                    + Tambah Social Media
                </a>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th width="100">Icon</th>
                                <th>Link</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        if ($result->num_rows > 0):
                            while ($item = $result->fetch_object()):
                        ?>
                            <tr>
                                <td class="text-center"><?= $no ?></td>

                                <td class="text-center">
                                    <img src="../../../storages/social_media/<?= $item->image ?>" alt="Icon">
                                </td>

                                <td>
                                    <div class="link-wrapper">
                                        <span class="link-col">
                                            <a href="<?= $item->link ?>" target="_blank"><?= $item->link ?></a>
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                 <div class="actions-col">
                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="../../actions/profile/destroy.php?id=<?= $item->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                                        </div>
                                    </td>
                            </tr>
                        <?php
                                $no++;
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="3" class="text-center">Belum ada data social media</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

<?php 
include '../../partials/footer.php'; 
include '../../partials/script.php'; 
?>