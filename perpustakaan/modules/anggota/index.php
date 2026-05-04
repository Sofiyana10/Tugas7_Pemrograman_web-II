<?php
$page_title = "Data Anggota";
require_once '../../config/database.php';
require_once '../../includes/header.php';

// pagination
$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// search + filter
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$jk = isset($_GET['jk']) ? $_GET['jk'] : '';

// HITUNG TOTAL DATA
$count_query = "SELECT COUNT(*) as total FROM anggota WHERE 1=1";

if (!empty($search)) {
    $count_query .= " AND (nama LIKE '%$search%' OR email LIKE '%$search%' OR telepon LIKE '%$search%')";
}
if (!empty($status)) {
    $count_query .= " AND status = '$status'";
}
if (!empty($jk)) {
    $count_query .= " AND jenis_kelamin = '$jk'";
}

$total_rows = $conn->query($count_query)->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// AMBIL DATA
$query = "SELECT * FROM anggota WHERE 1=1";

if (!empty($search)) {
    $query .= " AND (nama LIKE '%$search%' OR email LIKE '%$search%' OR telepon LIKE '%$search%')";
}
if (!empty($status)) {
    $query .= " AND status = '$status'";
}
if (!empty($jk)) {
    $query .= " AND jenis_kelamin = '$jk'";
}

$query .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($query);
?>

<div class="container">

    <!-- HEADER -->
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Data Anggota Perpustakaan</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="create.php" class="btn btn-primary">+ Tambah Anggota</a>
            <a href="export.php" class="btn btn-success">Export Excel</a>
        </div>
    </div>

    <!-- ALERT -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= $_GET['success'] ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= $_GET['error'] ?></div>
    <?php endif; ?>

    <!-- SEARCH + FILTER -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET">
                <div class="input-group">

                    <input type="text" name="search" class="form-control"
                        placeholder="Cari nama/email/telepon"
                        value="<?= $search ?>">

                    <select name="status" class="form-select">
                        <option value="">Status</option>
                        <option value="Aktif" <?= $status=='Aktif'?'selected':'' ?>>Aktif</option>
                        <option value="Nonaktif" <?= $status=='Nonaktif'?'selected':'' ?>>Nonaktif</option>
                    </select>

                    <select name="jk" class="form-select">
                        <option value="">Gender</option>
                        <option value="Laki-laki" <?= $jk=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                        <option value="Perempuan" <?= $jk=='Perempuan'?'selected':'' ?>>Perempuan</option>
                    </select>

                    <button class="btn btn-primary">Cari</button>

                    <?php if (!empty($search)): ?>
                        <a href="index.php" class="btn btn-secondary">Reset</a>
                    <?php endif; ?>

                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Anggota</h5>
        </div>

        <div class="card-body">

            <?php if ($result->num_rows > 0): ?>
                <div class="table-responsive">

                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Status</th>
                                <th width="130">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $no = $offset + 1; ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>

                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?php if (isset($row['foto']) && $row['foto'] != ''): ?>
                                            <img src="uploads/<?= $row['foto'] ?>" width="50">
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= $row['telepon'] ?></td>

                                    <td>
                                        <?php if ($row['status'] == 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>

                                    <td style="white-space: nowrap;">
                                        <div class="d-flex gap-1">
                                            <a href="edit.php?id=<?= $row['id_anggota'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete.php?id=<?= $row['id_anggota'] ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin?')">Hapus</a>
                                        </div>
                                    </td>

                                </tr>
                            <?php endwhile; ?>
                        </tbody>

                    </table>
                </div>

            <?php else: ?>
                <div class="alert alert-warning">
                    Tidak ada data anggota
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- PAGINATION -->
    <?php if ($total_pages > 1): ?>
        <nav class="mt-3">
            <ul class="pagination justify-content-center">

                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page-1 ?>&search=<?= $search ?>&status=<?= $status ?>&jk=<?= $jk ?>">
                        Previous
                    </a>
                </li>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>&status=<?= $status ?>&jk=<?= $jk ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page+1 ?>&search=<?= $search ?>&status=<?= $status ?>&jk=<?= $jk ?>">
                        Next
                    </a>
                </li>

            </ul>
        </nav>
    <?php endif; ?>

    <!-- STATISTIK (FIXED) -->
    <?php
    $total = $conn->query("SELECT COUNT(*) as jml FROM anggota")->fetch_assoc()['jml'];
    $aktif = $conn->query("SELECT COUNT(*) as jml FROM anggota WHERE status='Aktif'")->fetch_assoc()['jml'];
    $nonaktif = $conn->query("SELECT COUNT(*) as jml FROM anggota WHERE status='Nonaktif'")->fetch_assoc()['jml'];
    ?>

    <div class="alert alert-secondary mt-3 text-center">
        <strong>Total:</strong> <?= $total ?> |
        <span class="badge bg-success">Aktif: <?= $aktif ?></span>
        <span class="badge bg-danger">Nonaktif: <?= $nonaktif ?></span>
    </div>

</div>

<?php closeConnection(); ?>