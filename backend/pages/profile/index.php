<?php 
include '../../partials/header.php';
include '../../partials/navbar.php'; 

$qprofile = "SELECT * FROM profile";
$result = mysqli_query($connect, $qprofile) or die(mysqli_error($connect));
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

/* Header tabel */
.table th {
    background-color: #000; /* hitam */
    color: #fff; /* teks putih */
    text-align: center;
}

/* Deskripsi dengan tombol aksi horizontal */
.deskripsi-wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.deskripsi-col {
    max-width: 300px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Tombol aksi horizontal di samping */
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

/* Logo & Banner */
.table td img {
    border-radius: 8px;
    object-fit: cover;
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
                <h3 class="page-title">Dashboard</h3>
            </div>

            <div class="card p-4">
                <h4 class="card-title mb-3">Profile</h4>
                <a href="./create.php" class="btn btn-success mb-3">Tambah</a>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Deskripsi</th>
                                <th>Logo</th>
                                <th>Banner</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        $maxLength = 100; // limit deskripsi
                        while ($item = $result->fetch_object()):
                            $deskripsi = $item->deskripsi;
                            if (strlen($deskripsi) > $maxLength) {
                                $deskripsi = substr($deskripsi, 0, $maxLength) . '...';
                            }
                        ?>
                            <tr>
                                <td class="text-center"><?= $no ?></td>
                                <td><?= htmlspecialchars($item->nama) ?></td>
                                <td><?= htmlspecialchars($item->alamat) ?></td>
                                <td>
                                    <div class="deskripsi-wrapper">
                                        <span class="deskripsi-col"><?= htmlspecialchars($deskripsi) ?></span>
                                       
                                    </div>
                                </td>
                                <td class="text-center">
                                    <img src="../../../storages/profile/<?= $item->logo ?>" width="80" height="80" alt="Logo">
                                </td>
                                <td class="text-center">
                                    <img src="../../../storages/profile/<?= $item->banner ?>" width="100" height="80" alt="Banner">
                                </td>
                                <td class="text-center">
                                 <div class="actions-col">
                                            <a href="./detail.php?id=<?= $item->id ?>" class="btn btn-success btn-sm">Detail</a>
                                            <a href="./edit.php?id=<?= $item->id ?>" class="btn btn-warning btn-sm">Edit</a>
                                            <a href="../../actions/profile/destroy.php?id=<?= $item->id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                                        </div>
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

<?php 
include '../../partials/footer.php'; 
include '../../partials/script.php'; 
?>